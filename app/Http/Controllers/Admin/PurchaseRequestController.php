<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PurchaseRequest;
use App\Support\Workflow;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PurchaseRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = PurchaseRequest::with(['requester', 'workUnit', 'approver', 'purchaseOrder'])
            ->withCount('items');

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('pr_number', 'like', "%{$search}%")
                    ->orWhereHas('requester', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return Inertia::render('Admin/PurchaseRequests/Index', [
            'purchaseRequests' => $query->latest()->paginate(10)->withQueryString(),
            'filters' => $request->only('q', 'status'),
            'statuses' => Workflow::PR_STATUSES,
        ]);
    }
}
