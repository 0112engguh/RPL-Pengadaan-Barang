<?php

namespace App\Http\Controllers;

use App\Models\GoodsReceipt;
use App\Models\PurchaseOrder;
use App\Support\Recorder;
use App\Support\Workflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class GoodsReceiptController extends Controller
{
    public function index(Request $request)
    {
        $query = GoodsReceipt::with(['purchaseOrder.vendor', 'receiver']);

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('gr_number', 'like', "%{$search}%")
                    ->orWhereHas('purchaseOrder', fn ($po) => $po->where('po_number', 'like', "%{$search}%"));
            });
        }

        return Inertia::render('Procurement/GoodsReceipts/Index', [
            'goodsReceipts' => $query->latest()->paginate(10)->withQueryString(),
            'filters' => $request->only('q'),
        ]);
    }

    public function create(Request $request)
    {
        $poId = $request->query('purchase_order_id');
        abort_unless($poId, 404, 'Purchase Order tidak ditemukan.');

        $purchaseOrder = PurchaseOrder::with(['vendor', 'items.item.unitOfMeasure'])->findOrFail($poId);
        abort_unless($purchaseOrder->isOpen(), 403, 'PO ini sudah selesai.');

        return Inertia::render('Procurement/GoodsReceipts/Create', [
            'purchaseOrder' => [
                'id' => $purchaseOrder->id,
                'po_number' => $purchaseOrder->po_number,
                'vendor' => $purchaseOrder->vendor?->name,
                'status' => $purchaseOrder->status,
                'status_label' => Workflow::poLabel($purchaseOrder->status),
                'items' => $purchaseOrder->items->map(fn ($item) => [
                    'purchase_order_item_id' => $item->id,
                    'name' => $item->item?->name,
                    'code' => $item->item?->code,
                    'unit' => $item->item?->unitOfMeasure?->symbol,
                    'quantity' => $item->quantity,
                    'received' => $item->receivedQuantity(),
                    'rejected' => $item->rejectedQuantity(),
                    'remaining' => $item->remainingQuantity(),
                ]),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'purchase_order_id' => ['required', 'exists:purchase_orders,id'],
            'received_date' => ['required', 'date', 'before_or_equal:today'],
            'note' => ['nullable', 'string', 'max:1000'],
            'inspection_note' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.purchase_order_item_id' => ['required', 'distinct', 'exists:purchase_order_items,id'],
            'items.*.quantity_received' => ['required', 'integer', 'min:0'],
            'items.*.quantity_rejected' => ['required', 'integer', 'min:0'],
            'items.*.condition' => ['required', Rule::in(array_keys(Workflow::CONDITIONS))],
            'items.*.note' => ['nullable', 'string', 'max:500'],
        ]);

        $purchaseOrder = PurchaseOrder::with('items')->findOrFail($validated['purchase_order_id']);
        abort_unless($purchaseOrder->isOpen(), 422, 'PO ini sudah selesai.');

        DB::transaction(function () use ($validated, $purchaseOrder) {
            $gr = GoodsReceipt::create([
                'gr_number' => Recorder::number('gr_prefix', 'GR', GoodsReceipt::class, 'gr_number'),
                'purchase_order_id' => $purchaseOrder->id,
                'received_by' => Auth::id(),
                'received_date' => $validated['received_date'],
                'status' => 'draft',
                'note' => $validated['note'] ?? null,
                'inspection_note' => $validated['inspection_note'] ?? null,
            ]);

            $hasIssue = false;

            foreach ($validated['items'] as $line) {
                $poItem = $purchaseOrder->items->firstWhere('id', $line['purchase_order_item_id']);
                abort_unless($poItem, 422, 'Baris PO tidak valid.');

                $remaining = $poItem->remainingQuantity();
                abort_if($line['quantity_received'] > $remaining, 422, "Jumlah diterima melebihi sisa pesanan untuk {$poItem->item?->name}.");
                abort_if($line['quantity_rejected'] > $line['quantity_received'], 422, 'Jumlah ditolak tidak boleh melebihi jumlah diterima.');

                if ($line['quantity_rejected'] > 0 || $line['condition'] !== 'baik') {
                    $hasIssue = true;
                }

                $gr->items()->create([
                    'purchase_order_item_id' => $poItem->id,
                    'quantity_received' => $line['quantity_received'],
                    'quantity_rejected' => $line['quantity_rejected'],
                    'condition' => $line['condition'],
                    'matches_po' => $line['condition'] === 'baik' && $line['quantity_rejected'] === 0,
                    'note' => $line['note'] ?? null,
                ]);
            }

            $purchaseOrder->syncReceiptStatus();
            $gr->update(['status' => $purchaseOrder->status === 'selesai' ? 'lengkap' : 'sebagian']);

            Recorder::log('goods_receipt', "Penerimaan {$gr->gr_number} dicatat untuk {$purchaseOrder->po_number}.", $gr);

            if ($hasIssue) {
                $purchaseOrder->purchaseRequest?->update(['status' => 'perlu_retur']);
                $vendorUser = $purchaseOrder->vendor?->users()->where('is_active', true)->first();
                if ($vendorUser) {
                    Recorder::notify(
                        $vendorUser,
                        'Barang perlu retur',
                        "Penerimaan {$gr->gr_number} mencatat barang rusak/tidak sesuai untuk {$purchaseOrder->po_number}.",
                        route('vendor.returns.index')
                    );
                }
            }

            Recorder::notify(
                $purchaseOrder->purchaseRequest->requester,
                'Barang diterima',
                "Penerimaan {$gr->gr_number} untuk {$purchaseOrder->po_number} telah dicatat.",
                route('staff.purchase-requests.show', $purchaseOrder->purchase_request_id)
            );
        });

        return redirect()->route('procurement.goods-receipts.index')
            ->with('success', 'Berita Acara Penerimaan Barang berhasil dicatat.');
    }

    public function show(GoodsReceipt $goodsReceipt)
    {
        $goodsReceipt->load([
            'purchaseOrder.vendor',
            'purchaseOrder.purchaseRequest.requester',
            'receiver',
            'items.purchaseOrderItem.item.unitOfMeasure',
        ]);

        return Inertia::render('Procurement/GoodsReceipts/Show', [
            'goodsReceipt' => [
                'id' => $goodsReceipt->id,
                'gr_number' => $goodsReceipt->gr_number,
                'received_date' => $goodsReceipt->received_date?->format('d M Y'),
                'status' => $goodsReceipt->status,
                'status_label' => Workflow::grLabel($goodsReceipt->status),
                'note' => $goodsReceipt->note,
                'inspection_note' => $goodsReceipt->inspection_note,
                'receiver' => $goodsReceipt->receiver?->name,
                'po_number' => $goodsReceipt->purchaseOrder?->po_number,
                'po_id' => $goodsReceipt->purchase_order_id,
                'vendor' => $goodsReceipt->purchaseOrder?->vendor?->name,
                'requester' => $goodsReceipt->purchaseOrder?->purchaseRequest?->requester?->name,
                'items' => $goodsReceipt->items->map(fn ($item) => [
                    'id' => $item->id,
                    'name' => $item->purchaseOrderItem?->item?->name,
                    'unit' => $item->purchaseOrderItem?->item?->unitOfMeasure?->symbol,
                    'ordered' => $item->purchaseOrderItem?->quantity,
                    'quantity_received' => $item->quantity_received,
                    'quantity_rejected' => $item->quantity_rejected,
                    'condition' => $item->condition,
                    'condition_label' => Workflow::conditionLabel($item->condition),
                    'matches_po' => $item->matches_po,
                    'note' => $item->note,
                ]),
            ],
        ]);
    }
}
