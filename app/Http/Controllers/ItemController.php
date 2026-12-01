<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\UnitOfMeasure;
use App\Support\Recorder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with(['category', 'unitOfMeasure']);

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($category = $request->query('category')) {
            $query->where('category_id', $category);
        }

        if ($request->query('status') === 'active') {
            $query->where('is_active', true);
        } elseif ($request->query('status') === 'inactive') {
            $query->where('is_active', false);
        }

        return Inertia::render('Procurement/Items/Index', [
            'items' => $query->latest()->paginate(10)->withQueryString(),
            'categories' => ItemCategory::orderBy('name')->get(['id', 'name']),
            'filters' => $request->only('q', 'category', 'status'),
            'routePrefix' => $this->routePrefix($request),
        ]);
    }

    public function create(Request $request)
    {
        return Inertia::render('Procurement/Items/Create', [
            'item' => null,
            'categories' => ItemCategory::where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'units' => UnitOfMeasure::orderBy('name')->get(['id', 'name', 'symbol']),
            'routePrefix' => $this->routePrefix($request),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateItem($request);
        $item = Item::create($validated);
        Recorder::log('item_created', "Barang {$item->name} ditambahkan.", $item);

        return redirect()->route($this->routePrefix($request).'.items.index')
            ->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function show(Request $request, Item $item)
    {
        $item->load(['category', 'unitOfMeasure']);

        return Inertia::render('Procurement/Items/Show', [
            'item' => [
                'id' => $item->id,
                'code' => $item->code,
                'name' => $item->name,
                'category' => $item->category?->name,
                'unit' => $item->unitOfMeasure?->symbol,
                'unit_name' => $item->unitOfMeasure?->name,
                'description' => $item->description,
                'last_price' => $item->last_price,
                'is_active' => $item->is_active,
                'created_at' => $item->created_at?->format('d M Y'),
                'pr_usage' => $item->purchaseRequestItems()->count(),
                'po_usage' => $item->purchaseOrderItems()->count(),
            ],
            'routePrefix' => $this->routePrefix($request),
        ]);
    }

    public function edit(Request $request, Item $item)
    {
        return Inertia::render('Procurement/Items/Edit', [
            'item' => $item,
            'categories' => ItemCategory::where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'units' => UnitOfMeasure::orderBy('name')->get(['id', 'name', 'symbol']),
            'routePrefix' => $this->routePrefix($request),
        ]);
    }

    public function update(Request $request, Item $item)
    {
        $validated = $this->validateItem($request, $item);
        $item->update($validated);
        Recorder::log('item_updated', "Barang {$item->name} diperbarui.", $item);

        return redirect()->route($this->routePrefix($request).'.items.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Request $request, Item $item)
    {
        if ($item->purchaseRequestItems()->exists() || $item->purchaseOrderItems()->exists()) {
            return redirect()->back()->with('error', 'Barang yang sudah dipakai dalam transaksi tidak dapat dihapus. Nonaktifkan saja.');
        }

        $item->delete();

        return redirect()->route($this->routePrefix($request).'.items.index')
            ->with('success', 'Data barang berhasil dihapus.');
    }

    public function toggle(Item $item)
    {
        $item->update(['is_active' => ! $item->is_active]);

        return redirect()->back()->with('success', 'Status barang berhasil diubah.');
    }

    private function routePrefix(Request $request): string
    {
        return $request->routeIs('admin.*') ? 'admin' : 'procurement';
    }

    private function validateItem(Request $request, ?Item $item = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('items', 'code')->ignore($item?->id)],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:item_categories,id'],
            'unit_of_measure_id' => ['required', 'exists:units_of_measure,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'last_price' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['boolean'],
        ]);
    }
}
