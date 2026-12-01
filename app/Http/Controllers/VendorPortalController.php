<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\VendorDeliveryConfirmation;
use App\Support\Recorder;
use App\Support\Workflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class VendorPortalController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        abort_unless($user->vendor_id, 403, 'Akun vendor belum terhubung ke data vendor.');

        $query = PurchaseOrder::with('purchaseRequest')
            ->withCount('items')
            ->where('vendor_id', $user->vendor_id);

        if ($request->query('history') === '1') {
            $query->whereIn('status', ['selesai', 'dibatalkan']);
        } else {
            $query->whereNotIn('status', ['dibatalkan']);
        }

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('po_number', 'like', "%{$search}%")
                    ->orWhereHas('purchaseRequest', fn ($p) => $p->where('pr_number', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return Inertia::render('Vendor/PurchaseOrders/Index', [
            'purchaseOrders' => $query->latest()->paginate(10)->withQueryString(),
            'filters' => $request->only('q', 'status', 'history'),
            'statuses' => Workflow::PO_STATUSES,
            'mode' => $request->query('history') === '1' ? 'history' : 'active',
        ]);
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $this->authorizeVendor($purchaseOrder);
        $purchaseOrder->load(['purchaseRequest.requester', 'vendor', 'items.item.unitOfMeasure', 'deliveryConfirmations.user', 'returns']);

        return Inertia::render('Vendor/PurchaseOrders/Show', [
            'purchaseOrder' => [
                'id' => $purchaseOrder->id,
                'po_number' => $purchaseOrder->po_number,
                'pr_number' => $purchaseOrder->purchaseRequest?->pr_number,
                'requester' => $purchaseOrder->purchaseRequest?->requester?->name,
                'vendor' => $purchaseOrder->vendor?->name,
                'vendor_address' => $purchaseOrder->vendor?->address,
                'created_at' => $purchaseOrder->created_at?->format('d M Y H:i'),
                'expected_date' => $purchaseOrder->expected_date?->format('d M Y'),
                'confirmed_at' => $purchaseOrder->confirmed_at?->format('d M Y H:i'),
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
                'confirmations' => $purchaseOrder->deliveryConfirmations->sortByDesc('created_at')->map(fn ($c) => [
                    'id' => $c->id,
                    'status' => $c->status,
                    'note' => $c->note,
                    'estimated_delivery_date' => $c->estimated_delivery_date?->format('d M Y'),
                    'time' => $c->created_at?->format('d M Y H:i'),
                ])->values(),
                'returns' => $purchaseOrder->returns->map(fn ($r) => [
                    'id' => $r->id,
                    'return_number' => $r->return_number,
                    'status' => $r->status,
                    'status_label' => Workflow::returnLabel($r->status),
                ]),
            ],
        ]);
    }

    public function confirm(Request $request, PurchaseOrder $purchaseOrder)
    {
        $this->authorizeVendor($purchaseOrder);
        abort_unless($purchaseOrder->status === 'menunggu_konfirmasi_vendor', 422, 'PO ini tidak menunggu konfirmasi.');

        $validated = $request->validate([
            'estimated_delivery_date' => ['nullable', 'date', 'after_or_equal:today'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($purchaseOrder, $validated) {
            $purchaseOrder->update([
                'status' => 'dikonfirmasi_vendor',
                'confirmed_at' => now(),
            ]);
            $purchaseOrder->purchaseRequest?->update(['status' => 'diproses']);

            VendorDeliveryConfirmation::create([
                'purchase_order_id' => $purchaseOrder->id,
                'vendor_id' => $purchaseOrder->vendor_id,
                'user_id' => Auth::id(),
                'status' => 'dikonfirmasi',
                'estimated_delivery_date' => $validated['estimated_delivery_date'] ?? null,
                'note' => $validated['note'] ?? null,
            ]);

            Recorder::log('po_confirmed', "PO {$purchaseOrder->po_number} dikonfirmasi vendor.", $purchaseOrder);

            \App\Models\User::where('role', 'procurement')->where('is_active', true)->each(
                fn ($user) => Recorder::notify(
                    $user,
                    'PO dikonfirmasi vendor',
                    "{$purchaseOrder->po_number} telah dikonfirmasi.",
                    route('procurement.purchase-orders.show', $purchaseOrder->id)
                )
            );
        });

        return redirect()->back()->with('success', 'Purchase Order berhasil dikonfirmasi.');
    }

    public function ship(Request $request, PurchaseOrder $purchaseOrder)
    {
        $this->authorizeVendor($purchaseOrder);
        abort_unless(in_array($purchaseOrder->status, ['dikonfirmasi_vendor', 'dalam_pengiriman'], true), 422, 'PO ini belum dapat dikirim.');

        $validated = $request->validate([
            'estimated_delivery_date' => ['nullable', 'date'],
            'note' => ['required', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($purchaseOrder, $validated) {
            $purchaseOrder->update(['status' => 'dalam_pengiriman']);
            $purchaseOrder->purchaseRequest?->update(['status' => 'dalam_pengiriman']);

            VendorDeliveryConfirmation::create([
                'purchase_order_id' => $purchaseOrder->id,
                'vendor_id' => $purchaseOrder->vendor_id,
                'user_id' => Auth::id(),
                'status' => 'dikirim',
                'estimated_delivery_date' => $validated['estimated_delivery_date'] ?? null,
                'note' => $validated['note'],
            ]);

            Recorder::log('po_shipped', "PO {$purchaseOrder->po_number} dalam pengiriman.", $purchaseOrder);

            \App\Models\User::where('role', 'procurement')->where('is_active', true)->each(
                fn ($user) => Recorder::notify(
                    $user,
                    'Barang dalam pengiriman',
                    "Vendor mengirim barang untuk {$purchaseOrder->po_number}.",
                    route('procurement.purchase-orders.show', $purchaseOrder->id)
                )
            );
        });

        return redirect()->back()->with('success', 'Status pengiriman berhasil diperbarui.');
    }

    public function delay(Request $request, PurchaseOrder $purchaseOrder)
    {
        $this->authorizeVendor($purchaseOrder);
        abort_unless($purchaseOrder->isOpen(), 422, 'PO ini sudah selesai.');

        $validated = $request->validate([
            'note' => ['required', 'string', 'max:1000'],
            'estimated_delivery_date' => ['nullable', 'date'],
        ], [
            'note.required' => 'Alasan kendala pengiriman wajib diisi.',
        ]);

        VendorDeliveryConfirmation::create([
            'purchase_order_id' => $purchaseOrder->id,
            'vendor_id' => $purchaseOrder->vendor_id,
            'user_id' => Auth::id(),
            'status' => 'terlambat',
            'estimated_delivery_date' => $validated['estimated_delivery_date'] ?? null,
            'note' => $validated['note'],
        ]);

        Recorder::log('delivery_delayed', "Kendala pengiriman {$purchaseOrder->po_number} dilaporkan.", $purchaseOrder);

        \App\Models\User::where('role', 'procurement')->where('is_active', true)->each(
            fn ($user) => Recorder::notify(
                $user,
                'Kendala pengiriman',
                "{$purchaseOrder->po_number}: {$validated['note']}",
                route('procurement.purchase-orders.show', $purchaseOrder->id)
            )
        );

        return redirect()->back()->with('success', 'Informasi kendala pengiriman telah dikirim.');
    }

    private function authorizeVendor(PurchaseOrder $purchaseOrder): void
    {
        $user = Auth::user();
        abort_unless($user->isVendor() && $user->vendor_id, 403);
        abort_unless($purchaseOrder->vendor_id === $user->vendor_id, 403, 'Anda tidak berhak mengakses PO ini.');
    }
}
