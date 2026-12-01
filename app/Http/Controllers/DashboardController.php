<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\GoodsReceipt;
use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\ReturnRecord;
use App\Models\User;
use App\Models\Vendor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        return match (Auth::user()->role) {
            'super_admin' => $this->admin(),
            'approver' => $this->approver(),
            'procurement' => $this->procurement(),
            'vendor' => $this->vendor(),
            default => $this->staff(),
        };
    }

    public function staff(): Response
    {
        $userId = Auth::id();

        $stats = [
            'total' => PurchaseRequest::where('requested_by', $userId)->count(),
            'draft' => PurchaseRequest::where('requested_by', $userId)->where('status', 'draft')->count(),
            'pending' => PurchaseRequest::where('requested_by', $userId)->where('status', 'menunggu_persetujuan')->count(),
            'approved' => PurchaseRequest::where('requested_by', $userId)->whereIn('status', ['disetujui', 'po_dibuat', 'dalam_pengiriman', 'menunggu_penerimaan', 'selesai'])->count(),
            'rejected' => PurchaseRequest::where('requested_by', $userId)->where('status', 'ditolak')->count(),
        ];

        $recent = PurchaseRequest::where('requested_by', $userId)
            ->with('workUnit')
            ->latest()
            ->take(6)
            ->get()
            ->map(fn ($pr) => $this->prRow($pr));

        return Inertia::render('Staff/Dashboard', [
            'stats' => $stats,
            'recent' => $recent,
        ]);
    }

    public function approver(): Response
    {
        $stats = [
            'pending' => PurchaseRequest::where('status', 'menunggu_persetujuan')->count(),
            'approved' => PurchaseRequest::where('status', 'disetujui')->count(),
            'rejected' => PurchaseRequest::where('status', 'ditolak')->count(),
            'total' => PurchaseRequest::whereIn('status', ['menunggu_persetujuan', 'disetujui', 'ditolak'])->count(),
        ];

        $pending = PurchaseRequest::where('status', 'menunggu_persetujuan')
            ->with(['requester', 'workUnit'])
            ->oldest()
            ->take(6)
            ->get()
            ->map(fn ($pr) => $this->prRow($pr));

        $recent = PurchaseRequest::whereIn('status', ['disetujui', 'ditolak'])
            ->with(['requester', 'approver'])
            ->latest('approved_at')
            ->take(6)
            ->get()
            ->map(fn ($pr) => $this->prRow($pr));

        return Inertia::render('Approver/Dashboard', [
            'stats' => $stats,
            'pending' => $pending,
            'recent' => $recent,
        ]);
    }

    public function procurement(): Response
    {
        $stats = [
            'approved_ready' => PurchaseRequest::where('status', 'disetujui')->doesntHave('purchaseOrder')->count(),
            'total_po' => PurchaseOrder::count(),
            'waiting_vendor' => PurchaseOrder::whereIn('status', ['menunggu_konfirmasi_vendor', 'dikonfirmasi_vendor'])->count(),
            'waiting_receipt' => PurchaseOrder::whereIn('status', ['dalam_pengiriman', 'menunggu_penerimaan', 'diterima_sebagian', 'perlu_retur'])->count(),
            'open_returns' => ReturnRecord::whereIn('status', ['diminta', 'dikonfirmasi', 'dikirim_ulang'])->count(),
        ];

        $recent = PurchaseOrder::with('vendor', 'purchaseRequest')
            ->latest()
            ->take(6)
            ->get()
            ->map(fn ($po) => $this->poRow($po));

        $receipts = GoodsReceipt::with('purchaseOrder.vendor')
            ->latest()
            ->take(5)
            ->get()
            ->map(fn ($gr) => [
                'id' => $gr->id,
                'gr_number' => $gr->gr_number,
                'po_number' => $gr->purchaseOrder?->po_number,
                'vendor' => $gr->purchaseOrder?->vendor?->name,
                'received_date' => $gr->received_date?->format('d M Y'),
                'status' => $gr->status,
            ]);

        return Inertia::render('Procurement/Dashboard', [
            'stats' => $stats,
            'recent' => $recent,
            'receipts' => $receipts,
        ]);
    }

    public function vendor(): Response
    {
        $vendorId = Auth::user()->vendor_id;
        $vendor = Auth::user()->vendor;
        $base = PurchaseOrder::where('vendor_id', $vendorId);

        $stats = [
            'total' => (clone $base)->count(),
            'waiting_confirmation' => (clone $base)->where('status', 'menunggu_konfirmasi_vendor')->count(),
            'in_delivery' => (clone $base)->whereIn('status', ['dikonfirmasi_vendor', 'dalam_pengiriman'])->count(),
            'completed' => (clone $base)->where('status', 'selesai')->count(),
            'open_returns' => ReturnRecord::where('vendor_id', $vendorId)->whereIn('status', ['diminta', 'dikonfirmasi', 'dikirim_ulang'])->count(),
        ];

        $recent = (clone $base)->with('purchaseRequest')
            ->latest()
            ->take(6)
            ->get()
            ->map(fn ($po) => $this->poRow($po));

        $registration = \App\Models\VendorRegistration::with(['documents', 'histories.user'])
            ->where('approved_vendor_id', $vendorId)
            ->first();

        $registrationData = $registration ? [
            'registration_number' => $registration->registration_number,
            'company_name' => $registration->company_name,
            'business_type' => $registration->business_type,
            'npwp' => $registration->npwp,
            'nib' => $registration->nib,
            'company_email' => $registration->company_email,
            'company_phone' => $registration->company_phone,
            'address' => $registration->address,
            'website' => $registration->website,
            'pic_name' => $registration->pic_name,
            'pic_position' => $registration->pic_position,
            'pic_email' => $registration->pic_email,
            'pic_phone' => $registration->pic_phone,
            'status' => $registration->status,
            'status_label' => \App\Models\VendorRegistration::statusLabel($registration->status),
            'email_verified_at' => $registration->email_verified_at?->format('d M Y H:i'),
            'created_at' => $registration->created_at?->format('d M Y H:i'),
            'documents' => $registration->documents->map(fn ($doc) => [
                'id' => $doc->id,
                'document_type' => $doc->document_type,
                'type_label' => $doc->typeLabel(),
                'file_name' => $doc->file_name,
                'file_size' => $doc->formattedSize(),
                'download_url' => route('vendor-registration.document.download', $doc->id),
            ]),
            'histories' => $registration->histories->map(fn ($h) => [
                'id' => $h->id,
                'action' => $h->action,
                'action_label' => $h->actionLabel(),
                'status_after' => $h->status_after,
                'user_name' => $h->user?->name ?? 'Sistem',
                'note' => $h->note,
                'created_at' => $h->created_at?->format('d M Y H:i'),
            ]),
        ] : null;

        return Inertia::render('Vendor/Dashboard', [
            'stats' => $stats,
            'recent' => $recent,
            'registration' => $registrationData,
            'vendor' => $vendor ? [
                'id' => $vendor->id,
                'code' => $vendor->code,
                'name' => $vendor->name,
                'contact_person' => $vendor->contact_person,
                'phone' => $vendor->phone,
                'email' => $vendor->email,
                'address' => $vendor->address,
            ] : null,
        ]);
    }

    public function admin(): Response
    {
        $stats = [
            'total_pr' => PurchaseRequest::count(),
            'pending' => PurchaseRequest::where('status', 'menunggu_persetujuan')->count(),
            'in_process' => PurchaseOrder::whereIn('status', ['menunggu_konfirmasi_vendor', 'dikonfirmasi_vendor', 'dalam_pengiriman', 'menunggu_penerimaan', 'diterima_sebagian', 'perlu_retur'])->count(),
            'total_items' => Item::count(),
            'total_vendors' => Vendor::count(),
            'total_po' => PurchaseOrder::count(),
            'total_gr' => GoodsReceipt::count(),
            'total_users' => User::count(),
        ];

        $months = [];
        $prSeries = [];
        $poSeries = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->translatedFormat('M');
            $prSeries[] = PurchaseRequest::whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->count();
            $poSeries[] = PurchaseOrder::whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->count();
        }

        $statusRecap = collect(\App\Support\Workflow::PR_STATUSES)
            ->map(fn ($label, $status) => [
                'status' => $status,
                'label' => $label,
                'count' => PurchaseRequest::where('status', $status)->count(),
            ])->values();

        $activities = ActivityLog::with('user')
            ->latest()
            ->take(8)
            ->get()
            ->map(fn ($log) => [
                'id' => $log->id,
                'user' => $log->user?->name ?? 'Sistem',
                'description' => $log->description,
                'time' => $log->created_at?->diffForHumans(),
            ]);

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'chart' => [
                'labels' => $months,
                'pr' => $prSeries,
                'po' => $poSeries,
            ],
            'statusRecap' => $statusRecap,
            'activities' => $activities,
        ]);
    }

    private function prRow(PurchaseRequest $pr): array
    {
        return [
            'id' => $pr->id,
            'pr_number' => $pr->pr_number,
            'requester' => $pr->requester?->name,
            'work_unit' => $pr->workUnit?->name,
            'created_at' => $pr->created_at?->format('d M Y'),
            'status' => $pr->status,
            'items_count' => $pr->items()->count(),
        ];
    }

    private function poRow(PurchaseOrder $po): array

    {
        return [
            'id' => $po->id,
            'po_number' => $po->po_number,
            'pr_number' => $po->purchaseRequest?->pr_number,
            'vendor' => $po->vendor?->name,
            'total_amount' => $po->total_amount,
            'created_at' => $po->created_at?->format('d M Y'),
            'status' => $po->status,
        ];
    }
}
