<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ItemCategory;
use App\Models\UnitOfMeasure;
use App\Models\WorkUnit;
use App\Support\Recorder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class MasterDataController extends Controller
{
    public function index(Request $request)
    {
        // Tab dipertahankan di query string agar link pagination tetap membawanya.
        $tab = $request->query('tab');
        $tab = in_array($tab, ['categories', 'units', 'workUnits'], true) ? $tab : 'categories';

        return Inertia::render('Admin/MasterData/Index', [
            'tab' => $tab,
            'categories' => ItemCategory::withCount('items')->orderBy('name')->paginate(15, pageName: 'categories_page')->withQueryString(),
            'units' => UnitOfMeasure::withCount('items')->orderBy('name')->paginate(15, pageName: 'units_page')->withQueryString(),
            'workUnits' => WorkUnit::withCount('users')->orderBy('name')->paginate(15, pageName: 'work_units_page')->withQueryString(),
        ]);
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:item_categories,code'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['boolean'],
        ]);

        ItemCategory::create($validated);
        Recorder::log('category_created', "Kategori {$validated['name']} ditambahkan.");

        return redirect()->back()->with('success', 'Kategori barang berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, ItemCategory $category)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('item_categories', 'code')->ignore($category->id)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['boolean'],
        ]);

        $category->update($validated);

        return redirect()->back()->with('success', 'Kategori barang berhasil diperbarui.');
    }

    public function destroyCategory(ItemCategory $category)
    {
        if ($category->items()->exists()) {
            return redirect()->back()->with('error', 'Kategori masih dipakai oleh barang. Nonaktifkan saja.');
        }

        $category->delete();

        return redirect()->back()->with('success', 'Kategori barang berhasil dihapus.');
    }

    public function storeUnit(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:units_of_measure,code'],
            'name' => ['required', 'string', 'max:255'],
            'symbol' => ['required', 'string', 'max:20'],
        ]);

        UnitOfMeasure::create($validated);
        Recorder::log('uom_created', "Satuan {$validated['name']} ditambahkan.");

        return redirect()->back()->with('success', 'Satuan barang berhasil ditambahkan.');
    }

    public function updateUnit(Request $request, UnitOfMeasure $unit)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('units_of_measure', 'code')->ignore($unit->id)],
            'name' => ['required', 'string', 'max:255'],
            'symbol' => ['required', 'string', 'max:20'],
        ]);

        $unit->update($validated);

        return redirect()->back()->with('success', 'Satuan barang berhasil diperbarui.');
    }

    public function destroyUnit(UnitOfMeasure $unit)
    {
        if ($unit->items()->exists()) {
            return redirect()->back()->with('error', 'Satuan masih dipakai oleh barang.');
        }

        $unit->delete();

        return redirect()->back()->with('success', 'Satuan barang berhasil dihapus.');
    }

    public function storeWorkUnit(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:work_units,code'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['boolean'],
        ]);

        WorkUnit::create($validated);
        Recorder::log('work_unit_created', "Unit kerja {$validated['name']} ditambahkan.");

        return redirect()->back()->with('success', 'Unit kerja berhasil ditambahkan.');
    }

    public function updateWorkUnit(Request $request, WorkUnit $workUnit)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('work_units', 'code')->ignore($workUnit->id)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['boolean'],
        ]);

        $workUnit->update($validated);

        return redirect()->back()->with('success', 'Unit kerja berhasil diperbarui.');
    }

    public function destroyWorkUnit(WorkUnit $workUnit)
    {
        if ($workUnit->users()->exists() || $workUnit->purchaseRequests()->exists()) {
            return redirect()->back()->with('error', 'Unit kerja masih dipakai oleh pengguna atau pengajuan. Nonaktifkan saja.');
        }

        $workUnit->delete();

        return redirect()->back()->with('success', 'Unit kerja berhasil dihapus.');
    }
}
