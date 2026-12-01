<?php

namespace App\Http\Controllers;

use App\Models\GoodsReceipt;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\Vendor;
use App\Models\WorkUnit;
use App\Support\Workflow;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Inertia\Inertia;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $start = $request->query('start_date', now()->startOfMonth()->toDateString());
        $end = $request->query('end_date', now()->endOfMonth()->toDateString());
        $type = $request->query('type', 'pr');

        $prQuery = PurchaseRequest::with(['requester', 'workUnit', 'approver'])
            ->whereBetween('created_at', [$start.' 00:00:00', $end.' 23:59:59']);

        $poQuery = PurchaseOrder::with(['vendor', 'purchaseRequest'])
            ->whereBetween('created_at', [$start.' 00:00:00', $end.' 23:59:59']);

        $grQuery = GoodsReceipt::with(['purchaseOrder.vendor', 'receiver'])
            ->whereBetween('received_date', [$start, $end]);

        $stats = [
            'total_pr' => (clone $prQuery)->count(),
            'approved_pr' => (clone $prQuery)->whereIn('status', ['disetujui', 'po_dibuat', 'diproses', 'dalam_pengiriman', 'menunggu_penerimaan', 'diterima_sebagian', 'selesai'])->count(),
            'rejected_pr' => (clone $prQuery)->where('status', 'ditolak')->count(),
            'total_po' => (clone $poQuery)->count(),
            'total_po_value' => (clone $poQuery)->sum('total_amount'),
            'total_gr' => (clone $grQuery)->count(),
        ];

        // Paginate hanya dataset yang aktif sesuai type; page name per-type agar tidak bentrok.
        $datasetKey = match ($type) {
            'po' => 'purchaseOrders',
            'gr' => 'goodsReceipts',
            default => 'purchaseRequests',
        };

        $paginator = match ($type) {
            'po' => (clone $poQuery)->latest()->paginate(15, pageName: 'po_page')->withQueryString()->through(fn ($po) => [
                'id' => $po->id,
                'po_number' => $po->po_number,
                'pr_number' => $po->purchaseRequest?->pr_number,
                'vendor' => $po->vendor?->name,
                'created_at' => $po->created_at?->format('d M Y'),
                'total_amount' => $po->total_amount,
                'status' => $po->status,
                'status_label' => Workflow::poLabel($po->status),
            ]),
            'gr' => (clone $grQuery)->latest()->paginate(15, pageName: 'gr_page')->withQueryString()->through(fn ($gr) => [
                'id' => $gr->id,
                'gr_number' => $gr->gr_number,
                'po_number' => $gr->purchaseOrder?->po_number,
                'vendor' => $gr->purchaseOrder?->vendor?->name,
                'received_date' => $gr->received_date?->format('d M Y'),
                'status' => $gr->status,
                'status_label' => Workflow::grLabel($gr->status),
            ]),
            default => (clone $prQuery)->latest()->paginate(15, pageName: 'pr_page')->withQueryString()->through(fn ($pr) => [
                'id' => $pr->id,
                'pr_number' => $pr->pr_number,
                'requester' => $pr->requester?->name,
                'work_unit' => $pr->workUnit?->name,
                'created_at' => $pr->created_at?->format('d M Y'),
                'status' => $pr->status,
                'status_label' => Workflow::prLabel($pr->status),
            ]),
        };

        return Inertia::render('Reports/Index', [
            'filters' => [
                'start_date' => $start,
                'end_date' => $end,
                'type' => $type,
            ],
            'stats' => $stats,
            $datasetKey => $paginator,
            'byWorkUnit' => WorkUnit::withCount([
                'purchaseRequests as total_pr' => fn ($q) => $q->whereBetween('created_at', [$start.' 00:00:00', $end.' 23:59:59']),
                'purchaseRequests as approved_pr' => fn ($q) => $q->whereIn('status', ['disetujui', 'po_dibuat', 'diproses', 'dalam_pengiriman', 'menunggu_penerimaan', 'diterima_sebagian', 'selesai'])->whereBetween('created_at', [$start.' 00:00:00', $end.' 23:59:59']),
            ])->orderBy('name')->get(['id', 'name']),
            'byVendor' => Vendor::withCount(['purchaseOrders as total_po' => fn ($q) => $q->whereBetween('created_at', [$start.' 00:00:00', $end.' 23:59:59'])])
                ->withSum(['purchaseOrders as total_value' => fn ($q) => $q->whereBetween('created_at', [$start.' 00:00:00', $end.' 23:59:59'])], 'total_amount')
                ->orderByDesc('total_value')
                ->take(20)
                ->get(['id', 'name']),
            'byStatus' => collect(Workflow::PR_STATUSES)->map(fn ($label, $status) => [
                'status' => $status,
                'label' => $label,
                'count' => PurchaseRequest::where('status', $status)
                    ->whereBetween('created_at', [$start.' 00:00:00', $end.' 23:59:59'])
                    ->count(),
            ])->values(),
            'routePrefix' => $request->routeIs('procurement.*') ? 'procurement' : 'admin',
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $start = $request->query('start_date', now()->startOfMonth()->toDateString());
        $end = $request->query('end_date', now()->endOfMonth()->toDateString());
        $type = $request->query('type', 'pr');

        $rows = match ($type) {
            'po' => PurchaseOrder::with(['vendor', 'purchaseRequest'])
                ->whereBetween('created_at', [$start.' 00:00:00', $end.' 23:59:59'])
                ->get()
                ->map(fn ($po) => [
                    $po->po_number,
                    $po->purchaseRequest?->pr_number,
                    $po->vendor?->name,
                    $po->created_at?->format('Y-m-d'),
                    $po->total_amount,
                    Workflow::poLabel($po->status),
                ]),
            'gr' => GoodsReceipt::with(['purchaseOrder.vendor'])
                ->whereBetween('received_date', [$start, $end])
                ->get()
                ->map(fn ($gr) => [
                    $gr->gr_number,
                    $gr->purchaseOrder?->po_number,
                    $gr->purchaseOrder?->vendor?->name,
                    $gr->received_date?->format('Y-m-d'),
                    Workflow::grLabel($gr->status),
                ]),
            default => PurchaseRequest::with(['requester', 'workUnit'])
                ->whereBetween('created_at', [$start.' 00:00:00', $end.' 23:59:59'])
                ->get()
                ->map(fn ($pr) => [
                    $pr->pr_number,
                    $pr->requester?->name,
                    $pr->workUnit?->name,
                    $pr->created_at?->format('Y-m-d'),
                    Workflow::prLabel($pr->status),
                ]),
        };

        $headers = match ($type) {
            'po' => ['Nomor PO', 'Nomor PR', 'Vendor', 'Tanggal', 'Total', 'Status'],
            'gr' => ['Nomor GR', 'Nomor PO', 'Vendor', 'Tanggal Terima', 'Status'],
            default => ['Nomor PR', 'Pemohon', 'Unit Kerja', 'Tanggal', 'Status'],
        };

        $filename = "laporan-{$type}-{$start}-{$end}.csv";

        return response()->streamDownload(function () use ($headers, $rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $headers);
            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
