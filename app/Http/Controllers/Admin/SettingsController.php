<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Recorder;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SettingsController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Settings/Index', [
            'settings' => [
                'company_name' => Setting::get('company_name', 'SiPBarang'),
                'company_address' => Setting::get('company_address', ''),
                'pr_prefix' => Setting::get('pr_prefix', 'PR'),
                'po_prefix' => Setting::get('po_prefix', 'PO'),
                'gr_prefix' => Setting::get('gr_prefix', 'GR'),
                'return_prefix' => Setting::get('return_prefix', 'RET'),
            ],
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'company_address' => ['nullable', 'string', 'max:1000'],
            'pr_prefix' => ['required', 'string', 'max:10', 'alpha_num'],
            'po_prefix' => ['required', 'string', 'max:10', 'alpha_num'],
            'gr_prefix' => ['required', 'string', 'max:10', 'alpha_num'],
            'return_prefix' => ['required', 'string', 'max:10', 'alpha_num'],
        ]);

        foreach ($validated as $key => $value) {
            Setting::put($key, $value);
        }

        Recorder::log('settings_updated', 'Konfigurasi dasar aplikasi diperbarui.');

        return redirect()->back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
