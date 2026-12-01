<?php

namespace App\Http\Controllers;

use App\Models\ApprovalHistory;
use App\Models\PurchaseRequest;
use App\Support\Recorder;
use App\Support\Workflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ApprovalController extends Controller
{
    public function index(Request $request)
    {
        $query = PurchaseRequest::with(['requester', 'workUnit'])
            ->withCount('items')
            ->where('status', 'menunggu_persetujuan');

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('pr_number', 'like', "%{$search}%")
                    ->orWhereHas('requester', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        return Inertia::render('Approver/PurchaseRequests/Index', [
            'purchaseRequests' => $query->oldest()->paginate(10)->withQueryString(),
            'filters' => $request->only('q'),
            'counts' => [
                'pending' => PurchaseRequest::where('status', 'menunggu_persetujuan')->count(),
                'approved' => PurchaseRequest::where('status', 'disetujui')->count(),
                'rejected' => PurchaseRequest::where('status', 'ditolak')->count(),
            ],
        ]);
    }

    public function history(Request $request)
    {
        $query = PurchaseRequest::with(['requester', 'workUnit', 'approver'])
            ->withCount('items')
            ->whereIn('status', ['disetujui', 'ditolak', 'diproses', 'po_dibuat', 'dalam_pengiriman', 'menunggu_penerimaan', 'diterima_sebagian', 'perlu_retur', 'selesai']);

        if ($search = $request->query('q')) {
            $query->where('pr_number', 'like', "%{$search}%");
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return Inertia::render('Approver/PurchaseRequests/History', [
            'purchaseRequests' => $query->latest('approved_at')->paginate(10)->withQueryString(),
            'filters' => $request->only('q', 'status'),
            'statuses' => Workflow::PR_STATUSES,
        ]);
    }

    public function show(PurchaseRequest $purchaseRequest)
    {
        abort_unless(
            in_array($purchaseRequest->status, ['menunggu_persetujuan'], true)
            || $purchaseRequest->approved_by === Auth::id(),
            403
        );

        $purchaseRequest->load(['items.item.unitOfMeasure', 'workUnit', 'requester', 'approver', 'approvalHistories.user']);

        return Inertia::render('Approver/PurchaseRequests/Show', [
            'purchaseRequest' => [
                'id' => $purchaseRequest->id,
                'pr_number' => $purchaseRequest->pr_number,
                'reason' => $purchaseRequest->reason,
                'needed_date' => $purchaseRequest->needed_date?->format('d M Y'),
                'estimated_total' => $purchaseRequest->estimated_total,
                'status' => $purchaseRequest->status,
                'status_label' => Workflow::prLabel($purchaseRequest->status),
                'requester' => $purchaseRequest->requester?->name,
                'work_unit' => $purchaseRequest->workUnit?->name,
                'created_at' => $purchaseRequest->created_at?->format('d M Y H:i'),
                'submitted_at' => $purchaseRequest->submitted_at?->format('d M Y H:i'),
                'approved_by' => $purchaseRequest->approver?->name,
                'approved_at' => $purchaseRequest->approved_at?->format('d M Y H:i'),
                'approval_note' => $purchaseRequest->approval_note,
                'items' => $purchaseRequest->items->map(fn ($item) => [
                    'id' => $item->id,
                    'name' => $item->item?->name,
                    'code' => $item->item?->code,
                    'quantity' => $item->quantity,
                    'unit' => $item->item?->unitOfMeasure?->symbol,
                    'note' => $item->note,
                    'last_price' => $item->item?->last_price,
                ]),
                'histories' => $purchaseRequest->approvalHistories->sortBy('created_at')->map(fn ($h) => [
                    'id' => $h->id,
                    'action' => $h->action,
                    'note' => $h->note,
                    'user' => $h->user?->name,
                    'time' => $h->created_at?->format('d M Y H:i'),
                ])->values(),
            ],
        ]);
    }

    public function approve(Request $request, PurchaseRequest $purchaseRequest)
    {
        abort_unless($purchaseRequest->isPending(), 422, 'PR ini sudah diproses sebelumnya.');

        $validated = $request->validate([
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($purchaseRequest, $validated) {
            $purchaseRequest->update([
                'status' => 'disetujui',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'approval_note' => $validated['note'] ?? 'Disetujui.',
            ]);

            ApprovalHistory::create([
                'purchase_request_id' => $purchaseRequest->id,
                'user_id' => Auth::id(),
                'action' => 'approve',
                'note' => $validated['note'] ?? null,
            ]);

            Recorder::log('approve', "PR {$purchaseRequest->pr_number} disetujui.", $purchaseRequest);
            Recorder::notify(
                $purchaseRequest->requester,
                'Pengajuan disetujui',
                "{$purchaseRequest->pr_number} telah disetujui.",
                route('staff.purchase-requests.show', $purchaseRequest->id)
            );

            \App\Models\User::where('role', 'procurement')->where('is_active', true)->each(
                fn ($user) => Recorder::notify(
                    $user,
                    'PR siap diproses',
                    "{$purchaseRequest->pr_number} telah disetujui dan siap dibuatkan PO.",
                    route('procurement.purchase-requests.index')
                )
            );
        });

        return redirect()->route('approver.purchase-requests.index')
            ->with('success', "Purchase Request {$purchaseRequest->pr_number} telah disetujui.");
    }

    public function reject(Request $request, PurchaseRequest $purchaseRequest)
    {
        abort_unless($purchaseRequest->isPending(), 422, 'PR ini sudah diproses sebelumnya.');

        $validated = $request->validate([
            'note' => ['required', 'string', 'max:1000'],
        ], [
            'note.required' => 'Alasan penolakan wajib diisi.',
        ]);

        DB::transaction(function () use ($purchaseRequest, $validated) {
            $purchaseRequest->update([
                'status' => 'ditolak',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'approval_note' => $validated['note'],
            ]);

            ApprovalHistory::create([
                'purchase_request_id' => $purchaseRequest->id,
                'user_id' => Auth::id(),
                'action' => 'reject',
                'note' => $validated['note'],
            ]);

            Recorder::log('reject', "PR {$purchaseRequest->pr_number} ditolak.", $purchaseRequest);
            Recorder::notify(
                $purchaseRequest->requester,
                'Pengajuan ditolak',
                "{$purchaseRequest->pr_number} ditolak: {$validated['note']}",
                route('staff.purchase-requests.show', $purchaseRequest->id)
            );
        });

        return redirect()->route('approver.purchase-requests.index')
            ->with('success', "Purchase Request {$purchaseRequest->pr_number} telah ditolak.");
    }
}
