<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\Vendor;
use App\Support\Recorder;
use App\Support\Workflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class PurchaseOrderController extends Controller
{
    public function approvedRequests(Request $request)
    {
        $query = PurchaseRequest::with(['requester', 'workUnit'])
            ->withCount('items')
            ->where('status', 'disetujui')
            ->doesntHave('purchaseOrder');

        if ($search = $request->query('q')) {
            $query->where('pr_number', 'like', "%{$search}%");
        }

        return Inertia::render('Procurement/PurchaseRequests/ApprovedIndex', [
            'purchaseRequests' => $query->latest()->paginate(10)->withQueryString(),
            'filters' => $request->only('q'),
        ]);
    }

    public function showRequest(PurchaseRequest $purchaseRequest)
    {
        abort_unless($purchaseRequest->isApproved() && ! $purchaseRequest->purchaseOrder, 404, 'PR ini tidak tersedia untuk diproses.');

        $purchaseRequest->load(['items.item.unitOfMeasure', 'workUnit', 'requester', 'approver']);

        return Inertia::render('Procurement/PurchaseRequests/Show', [
            'purchaseRequest' => [
                'id' => $purchaseRequest->id,
                'pr_number' => $purchaseRequest->pr_number,
                'reason' => $purchaseRequest->reason,
                'needed_date' => $purchaseRequest->needed_date?->format('d M Y'),
                'status' => $purchaseRequest->status,
                'status_label' => Workflow::prLabel($purchaseRequest->status),
                'requester' => $purchaseRequest->requester?->name,
                'work_unit' => $purchaseRequest->workUnit?->name,
                'created_at' => $purchaseRequest->created_at?->format('d M Y H:i'),
                'approved_by' => $purchaseRequest->approver?->name,
                'approved_at' => $purchaseRequest->approved_at?->format('d M Y H:i'),
                'items' => $purchaseRequest->items->map(fn ($item) => [
                    'id' => $item->id,
                    'item_id' => $item->item_id,
                    'name' => $item->item?->name,
                    'code' => $item->item?->code,
                    'quantity' => $item->quantity,
                    'unit' => $item->item?->unitOfMeasure?->symbol,
                    'last_price' => $item->item?->last_price,
                ]),
            ],
        ]);
    }

    public function index(Request $request)
    {
        $query = PurchaseOrder::with(['vendor', 'purchaseRequest'])
            ->withCount('items');

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('po_number', 'like', "%{$search}%")
                    ->orWhereHas('vendor', fn ($v) => $v->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('purchaseRequest', fn ($p) => $p->where('pr_number', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return Inertia::render('Procurement/PurchaseOrders/Index', [
            'purchaseOrders' => $query->latest()->paginate(10)->withQueryString(),
            'filters' => $request->only('q', 'status'),
            'statuses' => Workflow::PO_STATUSES,
        ]);
    }

    public function create(Request $request)
    {
        $purchaseRequest = PurchaseRequest::with(['items.item.unitOfMeasure', 'requester', 'workUnit'])
            ->findOrFail($request->query('purchase_request_id'));

        abort_unless($purchaseRequest->isApproved() && ! $purchaseRequest->purchaseOrder, 403, 'PR ini tidak dapat diproses.');

        return Inertia::render('Procurement/PurchaseOrders/Create', [
            'purchaseRequest' => [
                'id' => $purchaseRequest->id,
                'pr_number' => $purchaseRequest->pr_number,
                'reason' => $purchaseRequest->reason,
                'requester' => $purchaseRequest->requester?->name,
                'work_unit' => $purchaseRequest->workUnit?->name,
                'items' => $purchaseRequest->items->map(fn ($item) => [
                    'item_id' => $item->item_id,
                    'name' => $item->item?->name,
                    'code' => $item->item?->code,
                    'quantity' => $item->quantity,
                    'unit' => $item->item?->unitOfMeasure?->symbol,
                    'last_price' => $item->item?->last_price,
                ]),
            ],
            'vendors' => Vendor::active()->orderBy('name')->get(['id', 'name', 'code']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'purchase_request_id' => ['required', 'exists:purchase_requests,id'],
            'vendor_id' => ['required', 'exists:vendors,id'],
            'delivery_address' => ['nullable', 'string', 'max:1000'],
            'delivery_note' => ['nullable', 'string', 'max:1000'],
            'expected_date' => ['nullable', 'date', 'after_or_equal:today'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'distinct', 'exists:items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
        ]);

        $purchaseRequest = PurchaseRequest::findOrFail($validated['purchase_request_id']);
        abort_unless($purchaseRequest->isApproved() && ! $purchaseRequest->purchaseOrder, 422, 'PR ini tidak dalam status disetujui atau sudah memiliki PO.');

        $po = DB::transaction(function () use ($validated, $purchaseRequest) {
            $total = 0;
            $lines = [];

            foreach ($validated['items'] as $item) {
                $subtotal = $item['quantity'] * $item['price'];
                $total += $subtotal;
                $lines[] = [
                    'item_id' => $item['item_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $subtotal,
                ];
            }

            $po = PurchaseOrder::create([
                'po_number' => Recorder::number('po_prefix', 'PO', PurchaseOrder::class, 'po_number'),
                'purchase_request_id' => $purchaseRequest->id,
                'vendor_id' => $validated['vendor_id'],
                'created_by' => Auth::id(),
                'delivery_address' => $validated['delivery_address'] ?? null,
                'delivery_note' => $validated['delivery_note'] ?? null,
                'expected_date' => $validated['expected_date'] ?? null,
                'total_amount' => $total,
                'status' => 'menunggu_konfirmasi_vendor',
            ]);

            foreach ($lines as $line) {
                $po->items()->create($line);
            }

            $purchaseRequest->update(['status' => 'po_dibuat']);

            Recorder::log('po_created', "PO {$po->po_number} dibuat untuk {$purchaseRequest->pr_number}.", $po);
            Recorder::notify(
                $purchaseRequest->requester,
                'PO telah dibuat',
                "Purchase Request {$purchaseRequest->pr_number} sudah diproses menjadi {$po->po_number}.",
                route('staff.purchase-requests.show', $purchaseRequest->id)
            );

            $po->load('vendor');
            \App\Models\User::where('vendor_id', $po->vendor_id)->where('role', 'vendor')->where('is_active', true)->each(
                fn ($user) => Recorder::notify(
                    $user,
                    'Purchase Order baru',
                    "{$po->po_number} menunggu konfirmasi Anda.",
                    route('vendor.purchase-orders.show', $po->id)
                )
            );

            return $po;
        });

        return redirect()->route('procurement.purchase-orders.show', $po->id)
            ->with('success', "Purchase Order {$po->po_number} berhasil diterbitkan.");
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load([
            'purchaseRequest.requester',
            'purchaseRequest.workUnit',
            'vendor',
            'creator',
            'deliveryConfirmations.user',
            'returns',
            'goodsReceipts.receiver',
        ]);

        $purchaseOrder->items->load(['item.unitOfMeasure'])
            ->each(fn ($item) => $item->append([]));

        $items = $purchaseOrder->items->map(fn ($item) => [
            'id' => $item->id,
            'name' => $item->item?->name,
            'code' => $item->item?->code,
            'quantity' => $item->quantity,
            'unit' => $item->item?->unitOfMeasure?->symbol,
            'price' => $item->price,
            'subtotal' => $item->subtotal,
            'received' => $item->receivedQuantity(),
            'rejected' => $item->rejectedQuantity(),
            'remaining' => $item->remainingQuantity(),
        ]);

        return Inertia::render('Procurement/PurchaseOrders/Show', [
            'purchaseOrder' => [
                'id' => $purchaseOrder->id,
                'po_number' => $purchaseOrder->po_number,
                'pr_number' => $purchaseOrder->purchaseRequest?->pr_number,
                'pr_id' => $purchaseOrder->purchase_request_id,
                'requester' => $purchaseOrder->purchaseRequest?->requester?->name,
                'work_unit' => $purchaseOrder->purchaseRequest?->workUnit?->name,
                'vendor' => $purchaseOrder->vendor?->name,
                'vendor_contact' => $purchaseOrder->vendor?->contact_person,
                'vendor_phone' => $purchaseOrder->vendor?->phone,
                'vendor_address' => $purchaseOrder->vendor?->address,
                'created_by' => $purchaseOrder->creator?->name,
                'created_at' => $purchaseOrder->created_at?->format('d M Y H:i'),
                'expected_date' => $purchaseOrder->expected_date?->format('d M Y'),
                'confirmed_at' => $purchaseOrder->confirmed_at?->format('d M Y H:i'),
                'delivery_address' => $purchaseOrder->delivery_address,
                'delivery_note' => $purchaseOrder->delivery_note,
                'total_amount' => $purchaseOrder->total_amount,
                'status' => $purchaseOrder->status,
                'status_label' => Workflow::poLabel($purchaseOrder->status),
                'items' => $items,
                'confirmations' => $purchaseOrder->deliveryConfirmations->sortByDesc('created_at')->map(fn ($c) => [
                    'id' => $c->id,
                    'status' => $c->status,
                    'note' => $c->note,
                    'estimated_delivery_date' => $c->estimated_delivery_date?->format('d M Y'),
                    'user' => $c->user?->name,
                    'time' => $c->created_at?->format('d M Y H:i'),
                ])->values(),
                'returns' => $purchaseOrder->returns->map(fn ($r) => [
                    'id' => $r->id,
                    'return_number' => $r->return_number,
                    'status' => $r->status,
                    'status_label' => Workflow::returnLabel($r->status),
                ]),
                'receipts' => $purchaseOrder->goodsReceipts->map(fn ($gr) => [
                    'id' => $gr->id,
                    'gr_number' => $gr->gr_number,
                    'received_date' => $gr->received_date?->format('d M Y'),
                    'status' => $gr->status,
                    'receiver' => $gr->receiver?->name,
                ]),
            ],
        ]);
    }

    public function pdf(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['purchaseRequest.requester', 'purchaseRequest.workUnit', 'vendor', 'creator', 'items.item.unitOfMeasure']);

        $data = [
            'purchaseOrder' => [
                'po_number' => $purchaseOrder->po_number,
                'pr_number' => $purchaseOrder->purchaseRequest?->pr_number,
                'vendor' => $purchaseOrder->vendor?->name,
                'vendor_contact' => $purchaseOrder->vendor?->contact_person,
                'vendor_phone' => $purchaseOrder->vendor?->phone,
                'vendor_address' => $purchaseOrder->vendor?->address,
                'created_by' => $purchaseOrder->creator?->name,
                'created_at' => $purchaseOrder->created_at?->format('d M Y'),
                'expected_date' => $purchaseOrder->expected_date?->format('d M Y'),
                'delivery_address' => $purchaseOrder->delivery_address,
                'delivery_note' => $purchaseOrder->delivery_note,
                'total_amount' => $purchaseOrder->total_amount,
                'items' => $purchaseOrder->items->map(fn ($item) => [
                    'name' => $item->item?->name,
                    'code' => $item->item?->code,
                    'quantity' => $item->quantity,
                    'unit' => $item->item?->unitOfMeasure?->symbol,
                    'price' => $item->price,
                    'subtotal' => $item->subtotal,
                ]),
            ],
            'company' => [
                'name' => \App\Models\Setting::get('company_name', 'SiPBarang'),
                'address' => \App\Models\Setting::get('company_address', ''),
            ],
        ];

        return \Barryvdh\DomPDF\Facade\Pdf::loadView('purchase-orders.pdf', $data)
            ->download("{$purchaseOrder->po_number}.pdf");
    }

    public function print(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['purchaseRequest.requester', 'purchaseRequest.workUnit', 'vendor', 'creator', 'items.item.unitOfMeasure']);

        return Inertia::render('Procurement/PurchaseOrders/Print', [
            'purchaseOrder' => [
                'id' => $purchaseOrder->id,
                'po_number' => $purchaseOrder->po_number,
                'pr_number' => $purchaseOrder->purchaseRequest?->pr_number,
                'requester' => $purchaseOrder->purchaseRequest?->requester?->name,
                'work_unit' => $purchaseOrder->purchaseRequest?->workUnit?->name,
                'vendor' => $purchaseOrder->vendor?->name,
                'vendor_contact' => $purchaseOrder->vendor?->contact_person,
                'vendor_phone' => $purchaseOrder->vendor?->phone,
                'vendor_address' => $purchaseOrder->vendor?->address,
                'created_by' => $purchaseOrder->creator?->name,
                'created_at' => $purchaseOrder->created_at?->format('d M Y'),
                'expected_date' => $purchaseOrder->expected_date?->format('d M Y'),
                'delivery_address' => $purchaseOrder->delivery_address,
                'delivery_note' => $purchaseOrder->delivery_note,
                'total_amount' => $purchaseOrder->total_amount,
                'status' => $purchaseOrder->status,
                'status_label' => Workflow::poLabel($purchaseOrder->status),
                'items' => $purchaseOrder->items->map(fn ($item) => [
                    'name' => $item->item?->name,
                    'code' => $item->item?->code,
                    'quantity' => $item->quantity,
                    'unit' => $item->item?->unitOfMeasure?->symbol,
                    'price' => $item->price,
                    'subtotal' => $item->subtotal,
                ]),
            ],
            'company' => [
                'name' => \App\Models\Setting::get('company_name', 'SiPBarang'),
                'address' => \App\Models\Setting::get('company_address', ''),
            ],
        ]);
    }
}
