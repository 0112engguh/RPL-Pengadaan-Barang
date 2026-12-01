<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Support\Recorder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $query = Vendor::withCount('purchaseOrders');

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%");
            });
        }

        if ($request->query('status') === 'active') {
            $query->where('is_active', true);
        } elseif ($request->query('status') === 'inactive') {
            $query->where('is_active', false);
        }

        return Inertia::render('Procurement/Vendors/Index', [
            'vendors' => $query->latest()->paginate(10)->withQueryString(),
            'filters' => $request->only('q', 'status'),
            'routePrefix' => $this->routePrefix($request),
        ]);
    }

    public function create(Request $request)
    {
        return Inertia::render('Procurement/Vendors/Create', [
            'vendor' => null,
            'routePrefix' => $this->routePrefix($request),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateVendor($request);

        $vendor = Vendor::create($validated);
        Recorder::log('vendor_created', "Vendor {$vendor->name} ditambahkan.", $vendor);

        return redirect()->route($this->routePrefix($request).'.vendors.index')
            ->with('success', 'Vendor berhasil ditambahkan.');
    }

    public function show(Request $request, Vendor $vendor)
    {
        $vendor->loadCount('purchaseOrders');

        return Inertia::render('Procurement/Vendors/Show', [
            'vendor' => [
                'id' => $vendor->id,
                'code' => $vendor->code,
                'name' => $vendor->name,
                'contact_person' => $vendor->contact_person,
                'phone' => $vendor->phone,
                'email' => $vendor->email,
                'address' => $vendor->address,
                'notes' => $vendor->notes,
                'is_active' => $vendor->is_active,
                'purchase_orders_count' => $vendor->purchase_orders_count,
                'created_at' => $vendor->created_at?->format('d M Y'),
            ],
            'purchaseOrders' => $vendor->purchaseOrders()
                ->with('purchaseRequest')
                ->latest()
                ->take(10)
                ->get()
                ->map(fn ($po) => [
                    'id' => $po->id,
                    'po_number' => $po->po_number,
                    'pr_number' => $po->purchaseRequest?->pr_number,
                    'total_amount' => $po->total_amount,
                    'status' => $po->status,
                    'created_at' => $po->created_at?->format('d M Y'),
                ]),
            'routePrefix' => $this->routePrefix($request),
        ]);
    }

    public function edit(Request $request, Vendor $vendor)
    {
        return Inertia::render('Procurement/Vendors/Edit', [
            'vendor' => $vendor,
            'routePrefix' => $this->routePrefix($request),
        ]);
    }

    public function update(Request $request, Vendor $vendor)
    {
        $validated = $this->validateVendor($request, $vendor);

        $vendor->update($validated);
        Recorder::log('vendor_updated', "Vendor {$vendor->name} diperbarui.", $vendor);

        return redirect()->route($this->routePrefix($request).'.vendors.index')
            ->with('success', 'Data vendor berhasil diperbarui.');
    }

    public function destroy(Request $request, Vendor $vendor)
    {
        if ($vendor->purchaseOrders()->exists() || $vendor->users()->exists()) {
            return redirect()->back()->with('error', 'Vendor yang memiliki PO atau akun pengguna tidak dapat dihapus. Nonaktifkan saja.');
        }

        $vendor->delete();

        return redirect()->route($this->routePrefix($request).'.vendors.index')
            ->with('success', 'Vendor berhasil dihapus.');
    }

    public function toggle(Vendor $vendor)
    {
        $vendor->update(['is_active' => ! $vendor->is_active]);

        return redirect()->back()->with('success', 'Status vendor berhasil diubah.');
    }

    private function routePrefix(Request $request): string
    {
        return $request->routeIs('admin.*') ? 'admin' : 'procurement';
    }

    private function validateVendor(Request $request, ?Vendor $vendor = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('vendors', 'code')->ignore($vendor?->id)],
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['boolean'],
        ]);
    }
}
