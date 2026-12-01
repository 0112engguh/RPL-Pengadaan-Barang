<?php

namespace App\Http\Controllers;

use App\Models\ApprovalHistory;
use App\Models\Item;
use App\Models\PurchaseRequest;
use App\Models\User;
use App\Support\Recorder;
use App\Support\Workflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class PurchaseRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = PurchaseRequest::with(['workUnit', 'approver'])
            ->withCount('items')
            ->where('requested_by', Auth::id());

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('pr_number', 'like', "%{$search}%")
                    ->orWhere('reason', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return Inertia::render('Staff/PurchaseRequests/Index', [
            'purchaseRequests' => $query->latest()->paginate(10)->withQueryString(),
            'filters' => $request->only('q', 'status'),
            'statuses' => Workflow::PR_STATUSES,
        ]);
    }

    public function history(Request $request)
    {
        $query = PurchaseRequest::with(['workUnit', 'approver'])
            ->withCount('items')
            ->where('requested_by', Auth::id())
            ->whereIn('status', ['disetujui', 'ditolak', 'diproses', 'po_dibuat', 'menunggu_konfirmasi_vendor', 'dalam_pengiriman', 'menunggu_penerimaan', 'diterima_sebagian', 'perlu_retur', 'selesai']);

        if ($search = $request->query('q')) {
            $query->where('pr_number', 'like', "%{$search}%");
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return Inertia::render('Staff/PurchaseRequests/Index', [
            'purchaseRequests' => $query->latest()->paginate(10)->withQueryString(),
            'filters' => $request->only('q', 'status'),
            'statuses' => Workflow::PR_STATUSES,
        ]);
    }

    public function create()
    {
        return Inertia::render('Staff/PurchaseRequests/Create', [
            'items' => Item::active()
                ->with('unitOfMeasure:id,symbol', 'category:id,name')
                ->orderBy('name')
                ->get(['id', 'code', 'name', 'category_id', 'unit_of_measure_id', 'last_price']),
            'purchaseRequest' => null,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateRequest($request);

        $pr = DB::transaction(function () use ($validated) {
            $status = $validated['action'] === 'submit' ? 'menunggu_persetujuan' : 'draft';

            $pr = PurchaseRequest::create([
                'pr_number' => Recorder::number('pr_prefix', 'PR', PurchaseRequest::class, 'pr_number'),
                'requested_by' => Auth::id(),
                'work_unit_id' => Auth::user()->work_unit_id,
                'reason' => $validated['reason'],
                'needed_date' => $validated['needed_date'] ?? null,
                'estimated_total' => $validated['estimated_total'] ?? 0,
                'status' => $status,
                'submitted_at' => $status === 'menunggu_persetujuan' ? now() : null,
            ]);

            $this->syncItems($pr, $validated['items']);

            if ($status === 'menunggu_persetujuan') {
                $this->recordSubmission($pr);
            }

            return $pr;
        });

        return redirect()->route('staff.purchase-requests.show', $pr->id)
            ->with('success', $validated['action'] === 'submit'
                ? "Purchase Request {$pr->pr_number} berhasil dikirim untuk persetujuan."
                : "Draft {$pr->pr_number} berhasil disimpan.");
    }

    public function show(PurchaseRequest $purchaseRequest)
    {
        abort_unless($purchaseRequest->requested_by === Auth::id() || Auth::user()->isSuperAdmin(), 403);

        return Inertia::render('Staff/PurchaseRequests/Show', [
            'purchaseRequest' => $this->detail($purchaseRequest),
        ]);
    }

    public function edit(PurchaseRequest $purchaseRequest)
    {
        abort_unless($purchaseRequest->requested_by === Auth::id(), 403);
        abort_unless($purchaseRequest->isEditable(), 403, 'Pengajuan ini tidak dapat diubah.');

        return Inertia::render('Staff/PurchaseRequests/Create', [
            'items' => Item::active()
                ->with('unitOfMeasure:id,symbol', 'category:id,name')
                ->orderBy('name')
                ->get(['id', 'code', 'name', 'category_id', 'unit_of_measure_id', 'last_price']),
            'purchaseRequest' => $purchaseRequest->load('items'),
        ]);
    }

    public function update(Request $request, PurchaseRequest $purchaseRequest)
    {
        abort_unless($purchaseRequest->requested_by === Auth::id(), 403);
        abort_unless($purchaseRequest->isEditable(), 403, 'Pengajuan ini tidak dapat diubah.');

        $validated = $this->validateRequest($request);

        DB::transaction(function () use ($validated, $purchaseRequest) {
            $status = $validated['action'] === 'submit' ? 'menunggu_persetujuan' : 'draft';

            $purchaseRequest->update([
                'reason' => $validated['reason'],
                'needed_date' => $validated['needed_date'] ?? null,
                'estimated_total' => $validated['estimated_total'] ?? 0,
                'status' => $status,
                'submitted_at' => $status === 'menunggu_persetujuan' ? now() : null,
                'approved_by' => null,
                'approved_at' => null,
                'approval_note' => null,
            ]);

            $purchaseRequest->items()->delete();
            $this->syncItems($purchaseRequest, $validated['items']);

            if ($status === 'menunggu_persetujuan') {
                $this->recordSubmission($purchaseRequest);
            }
        });

        return redirect()->route('staff.purchase-requests.show', $purchaseRequest->id)
            ->with('success', 'Purchase Request berhasil diperbarui.');
    }

    public function submit(PurchaseRequest $purchaseRequest)
    {
        abort_unless($purchaseRequest->requested_by === Auth::id(), 403);
        abort_unless($purchaseRequest->isEditable(), 403, 'Pengajuan ini tidak dapat dikirim ulang.');

        DB::transaction(function () use ($purchaseRequest) {
            $purchaseRequest->update([
                'status' => 'menunggu_persetujuan',
                'submitted_at' => now(),
                'approved_by' => null,
                'approved_at' => null,
                'approval_note' => null,
            ]);
            $this->recordSubmission($purchaseRequest);
        });

        return redirect()->back()->with('success', "Purchase Request {$purchaseRequest->pr_number} dikirim untuk persetujuan.");
    }

    public function destroy(PurchaseRequest $purchaseRequest)
    {
        abort_unless($purchaseRequest->requested_by === Auth::id(), 403);
        abort_unless(in_array($purchaseRequest->status, ['draft', 'ditolak'], true), 403, 'PR yang sudah diproses tidak bisa dihapus.');

        $purchaseRequest->delete();

        return redirect()->route('staff.purchase-requests.index')
            ->with('success', 'Purchase Request berhasil dihapus.');
    }

    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
            'needed_date' => ['nullable', 'date'],
            'estimated_total' => ['nullable', 'numeric', 'min:0'],
            'action' => ['required', Rule::in(['draft', 'submit'])],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'distinct', 'exists:items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'items.*.note' => ['nullable', 'string', 'max:500'],
        ], [
            'items.required' => 'Tambahkan minimal satu barang.',
            'items.*.item_id.distinct' => 'Barang yang sama tidak boleh dipilih dua kali.',
            'items.*.quantity.min' => 'Jumlah barang minimal 1.',
            'reason.required' => 'Alasan pengajuan wajib diisi.',
        ]);
    }

    private function syncItems(PurchaseRequest $pr, array $items): void
    {
        foreach ($items as $item) {
            $pr->items()->create([
                'item_id' => $item['item_id'],
                'quantity' => $item['quantity'],
                'note' => $item['note'] ?? null,
            ]);
        }
    }

    private function recordSubmission(PurchaseRequest $pr): void
    {
        ApprovalHistory::create([
            'purchase_request_id' => $pr->id,
            'user_id' => Auth::id(),
            'action' => 'submit',
            'note' => 'Pengajuan dikirim untuk persetujuan.',
        ]);

        Recorder::log('submit', "PR {$pr->pr_number} dikirim untuk persetujuan.", $pr);

        User::where('role', 'approver')->where('is_active', true)->each(
            fn (User $approver) => Recorder::notify(
                $approver,
                'Pengajuan baru menunggu persetujuan',
                "{$pr->requester?->name} mengirim {$pr->pr_number}.",
                route('approver.purchase-requests.show', $pr->id)
            )
        );
    }

    private function detail(PurchaseRequest $pr): array
    {
        $pr->load(['items.item.unitOfMeasure', 'workUnit', 'requester', 'approver', 'approvalHistories.user', 'purchaseOrder.vendor']);

        return [
            'id' => $pr->id,
            'pr_number' => $pr->pr_number,
            'reason' => $pr->reason,
            'needed_date' => $pr->needed_date?->format('d M Y'),
            'estimated_total' => $pr->estimated_total,
            'status' => $pr->status,
            'status_label' => Workflow::prLabel($pr->status),
            'requester' => $pr->requester?->name,
            'work_unit' => $pr->workUnit?->name,
            'created_at' => $pr->created_at?->format('d M Y H:i'),
            'submitted_at' => $pr->submitted_at?->format('d M Y H:i'),
            'approved_by' => $pr->approver?->name,
            'approved_at' => $pr->approved_at?->format('d M Y H:i'),
            'approval_note' => $pr->approval_note,
            'items' => $pr->items->map(fn ($item) => [
                'id' => $item->id,
                'name' => $item->item?->name,
                'code' => $item->item?->code,
                'quantity' => $item->quantity,
                'unit' => $item->item?->unitOfMeasure?->symbol,
                'note' => $item->note,
                'last_price' => $item->item?->last_price,
            ]),
            'histories' => $pr->approvalHistories->sortBy('created_at')->map(fn ($h) => [
                'id' => $h->id,
                'action' => $h->action,
                'note' => $h->note,
                'user' => $h->user?->name,
                'time' => $h->created_at?->format('d M Y H:i'),
            ])->values(),
            'purchase_order' => $pr->purchaseOrder ? [
                'id' => $pr->purchaseOrder->id,
                'po_number' => $pr->purchaseOrder->po_number,
                'vendor' => $pr->purchaseOrder->vendor?->name,
                'status' => $pr->purchaseOrder->status,
            ] : null,
        ];
    }
}
