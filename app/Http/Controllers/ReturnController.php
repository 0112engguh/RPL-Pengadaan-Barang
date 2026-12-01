<?php

namespace App\Http\Controllers;

use App\Models\GoodsReceipt;
use App\Models\PurchaseOrder;
use App\Models\ReturnRecord;
use App\Support\Recorder;
use App\Support\Workflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isVendor = $user->isVendor();
        $query = ReturnRecord::with(['purchaseOrder', 'vendor', 'requester']);

        if ($isVendor) {
            $query->where('vendor_id', $user->vendor_id);
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('return_number', 'like', "%{$search}%")
                    ->orWhereHas('purchaseOrder', fn ($po) => $po->where('po_number', 'like', "%{$search}%"));
            });
        }

        return Inertia::render('Returns/Index', [
            'returns' => $query->latest()->paginate(10)->withQueryString(),
            'filters' => $request->only('q', 'status'),
            'statuses' => Workflow::RETURN_STATUSES,
            'mode' => $isVendor ? 'vendor' : 'procurement',
        ]);
    }

    public function show(ReturnRecord $return)
    {
        $this->authorizeReturn($return);
        $return->load(['purchaseOrder.vendor', 'goodsReceipt', 'requester', 'vendor']);

        return Inertia::render('Returns/Show', [
            'returnRecord' => [
                'id' => $return->id,
                'return_number' => $return->return_number,
                'reason' => $return->reason,
                'status' => $return->status,
                'status_label' => Workflow::returnLabel($return->status),
                'resolution_note' => $return->resolution_note,
                'expected_date' => $return->expected_date?->format('d M Y'),
                'created_at' => $return->created_at?->format('d M Y H:i'),
                'requester' => $return->requester?->name,
                'vendor' => $return->vendor?->name,
                'po_id' => $return->purchase_order_id,
                'po_number' => $return->purchaseOrder?->po_number,
                'gr_number' => $return->goodsReceipt?->gr_number,
            ],
            'mode' => Auth::user()->isVendor() ? 'vendor' : 'procurement',
        ]);
    }

    public function create(Request $request)
    {
        $poId = $request->query('purchase_order_id');
        $purchaseOrder = PurchaseOrder::with(['vendor', 'goodsReceipts'])->findOrFail($poId);
        abort_unless($purchaseOrder->isOpen() || $purchaseOrder->status === 'perlu_retur', 403, 'PO ini tidak dapat diretur.');

        return Inertia::render('Returns/Create', [
            'purchaseOrder' => [
                'id' => $purchaseOrder->id,
                'po_number' => $purchaseOrder->po_number,
                'vendor' => $purchaseOrder->vendor?->name,
                'status' => $purchaseOrder->status,
            ],
            'receipts' => $purchaseOrder->goodsReceipts->map(fn ($gr) => [
                'id' => $gr->id,
                'gr_number' => $gr->gr_number,
                'received_date' => $gr->received_date?->format('d M Y'),
            ]),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'purchase_order_id' => ['required', 'exists:purchase_orders,id'],
            'goods_receipt_id' => ['nullable', 'exists:goods_receipts,id'],
            'reason' => ['required', 'string', 'max:1000'],
            'expected_date' => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        $purchaseOrder = PurchaseOrder::with('purchaseRequest')->findOrFail($validated['purchase_order_id']);
        abort_unless($purchaseOrder->isOpen(), 422, 'PO ini sudah selesai.');

        $return = DB::transaction(function () use ($validated, $purchaseOrder) {
            $return = ReturnRecord::create([
                'return_number' => Recorder::number('return_prefix', 'RET', ReturnRecord::class, 'return_number'),
                'purchase_order_id' => $purchaseOrder->id,
                'goods_receipt_id' => $validated['goods_receipt_id'] ?? null,
                'requested_by' => Auth::id(),
                'vendor_id' => $purchaseOrder->vendor_id,
                'reason' => $validated['reason'],
                'status' => 'diminta',
                'expected_date' => $validated['expected_date'] ?? null,
            ]);

            $purchaseOrder->update(['status' => 'perlu_retur']);
            $purchaseOrder->purchaseRequest?->update(['status' => 'perlu_retur']);

            Recorder::log('return_requested', "Retur {$return->return_number} diminta untuk {$purchaseOrder->po_number}.", $return);

            $vendorUser = $purchaseOrder->vendor?->users()->where('is_active', true)->first();
            if ($vendorUser) {
                Recorder::notify(
                    $vendorUser,
                    'Permintaan retur baru',
                    "{$return->return_number} untuk {$purchaseOrder->po_number} membutuhkan konfirmasi Anda.",
                    route('vendor.returns.show', $return->id)
                );
            }

            return $return;
        });

        return redirect()->route('procurement.returns.show', $return->id)
            ->with('success', "Permintaan retur {$return->return_number} berhasil dibuat.");
    }

    public function confirm(Request $request, ReturnRecord $return)
    {
        $this->authorizeVendor($return);
        abort_unless($return->status === 'diminta', 422, 'Retur ini sudah diproses.');

        $validated = $request->validate([
            'resolution_note' => ['required', 'string', 'max:1000'],
            'expected_date' => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        $return->update([
            'status' => 'dikonfirmasi',
            'resolution_note' => $validated['resolution_note'],
            'expected_date' => $validated['expected_date'] ?? $return->expected_date,
        ]);

        Recorder::log('return_confirmed', "Retur {$return->return_number} dikonfirmasi vendor.", $return);
        Recorder::notify(
            $return->requester,
            'Retur dikonfirmasi vendor',
            "{$return->return_number} telah dikonfirmasi vendor.",
            route('procurement.returns.show', $return->id)
        );

        return redirect()->back()->with('success', 'Retur berhasil dikonfirmasi.');
    }

    public function ship(Request $request, ReturnRecord $return)
    {
        $this->authorizeVendor($return);
        abort_unless(in_array($return->status, ['dikonfirmasi', 'diminta'], true), 422, 'Retur ini tidak dapat dikirim ulang.');

        $validated = $request->validate([
            'resolution_note' => ['required', 'string', 'max:1000'],
        ]);

        $return->update([
            'status' => 'dikirim_ulang',
            'resolution_note' => $validated['resolution_note'],
        ]);

        Recorder::log('return_shipped', "Pengganti retur {$return->return_number} dikirim vendor.", $return);
        Recorder::notify(
            $return->requester,
            'Barang pengganti dikirim',
            "Vendor mengirim ulang barang untuk {$return->return_number}.",
            route('procurement.returns.show', $return->id)
        );

        return redirect()->back()->with('success', 'Pengiriman ulang berhasil dicatat.');
    }

    public function reject(Request $request, ReturnRecord $return)
    {
        $this->authorizeVendor($return);
        abort_unless(in_array($return->status, ['diminta', 'dikonfirmasi'], true), 422, 'Retur ini tidak dapat ditolak.');

        $validated = $request->validate([
            'resolution_note' => ['required', 'string', 'max:1000'],
        ]);

        $return->update([
            'status' => 'ditolak',
            'resolution_note' => $validated['resolution_note'],
        ]);

        Recorder::log('return_rejected', "Retur {$return->return_number} ditolak vendor.", $return);
        Recorder::notify(
            $return->requester,
            'Retur ditolak vendor',
            "{$return->return_number} ditolak: {$validated['resolution_note']}",
            route('procurement.returns.show', $return->id)
        );

        return redirect()->back()->with('success', 'Penolakan retur dicatat.');
    }

    public function complete(Request $request, ReturnRecord $return)
    {
        abort_unless($return->status === 'dikirim_ulang', 422, 'Retur belum dikirim ulang oleh vendor.');

        $validated = $request->validate([
            'resolution_note' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($return, $validated) {
            $return->update([
                'status' => 'selesai',
                'resolution_note' => $validated['resolution_note'] ?? $return->resolution_note,
            ]);

            $po = $return->purchaseOrder;
            $openReturns = $po->returns()->whereIn('status', ['diminta', 'dikonfirmasi', 'dikirim_ulang'])->exists();

            if (! $openReturns) {
                $po->syncReceiptStatus();
            }

            Recorder::log('return_completed', "Retur {$return->return_number} diselesaikan.", $return);

            $vendorUser = $return->vendor?->users()->where('is_active', true)->first();
            if ($vendorUser) {
                Recorder::notify(
                    $vendorUser,
                    'Retur selesai',
                    "Retur {$return->return_number} telah diselesaikan.",
                    route('vendor.returns.show', $return->id)
                );
            }
        });

        return redirect()->back()->with('success', 'Retur telah diselesaikan.');
    }

    private function authorizeReturn(ReturnRecord $return): void
    {
        $user = Auth::user();

        if ($user->isVendor()) {
            abort_unless($return->vendor_id === $user->vendor_id, 403, 'Anda tidak berhak mengakses retur ini.');
        }
    }

    private function authorizeVendor(ReturnRecord $return): void
    {
        abort_unless(Auth::user()->isVendor(), 403);
        abort_unless($return->vendor_id === Auth::user()->vendor_id, 403, 'Anda tidak berhak memproses retur ini.');
    }
}
