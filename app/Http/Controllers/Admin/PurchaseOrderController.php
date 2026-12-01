<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrder;
use App\Support\Workflow;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = PurchaseOrder::with(['vendor', 'purchaseRequest'])
            ->withCount('items');

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('po_number', 'like', "%{$search}%")
                    ->orWhereHas('vendor', fn ($v) => $v->where('name', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return Inertia::render('Admin/PurchaseOrders/Index', [
            'purchaseOrders' => $query->latest()->paginate(10)->withQueryString(),
            'filters' => $request->only('q', 'status'),
            'statuses' => Workflow::PO_STATUSES,
        ]);
    }
}
