<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Vendor;
use App\Models\WorkUnit;
use App\Support\Recorder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['workUnit', 'vendor']);

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role = $request->query('role')) {
            $query->where('role', $role);
        }

        return Inertia::render('Admin/Users/Index', [
            'users' => $query->latest()->paginate(10)->withQueryString(),
            'filters' => $request->only('q', 'role'),
            'roles' => \App\Support\Workflow::ROLES,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Users/Create', [
            'user' => null,
            'workUnits' => WorkUnit::where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'vendors' => Vendor::where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'roles' => \App\Support\Workflow::ROLES,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateUser($request);
        $user = User::create($validated);
        Recorder::log('user_created', "Akun {$user->name} ditambahkan.", $user);

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return Inertia::render('Admin/Users/Edit', [
            'user' => $user,
            'workUnits' => WorkUnit::where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'vendors' => Vendor::where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'roles' => \App\Support\Workflow::ROLES,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $validated = $this->validateUser($request, $user);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);
        Recorder::log('user_updated', "Akun {$user->name} diperbarui.", $user);

        return redirect()->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }

    public function toggle(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        return redirect()->back()->with('success', 'Status akun berhasil diubah.');
    }

    public function resetPassword(User $user)
    {
        $password = Str::password(12, symbols: false);
        $user->update(['password' => $password]);

        Recorder::log('password_reset', "Password akun {$user->name} direset.", $user);

        return redirect()->back()->with('success', "Password sementara untuk {$user->name}: {$password} (tampilkan sekali, minta pengguna segera menggantinya).");
    }

    private function validateUser(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8'],
            'role' => ['required', Rule::in(array_keys(\App\Support\Workflow::ROLES))],
            'work_unit_id' => ['nullable', 'required_if:role,staff', 'exists:work_units,id'],
            'vendor_id' => ['nullable', 'required_if:role,vendor', 'exists:vendors,id'],
            'phone' => ['nullable', 'string', 'max:50'],
            'is_active' => ['boolean'],
        ], [
            'work_unit_id.required_if' => 'Unit kerja wajib dipilih untuk role Staff.',
            'vendor_id.required_if' => 'Vendor wajib dipilih untuk role Vendor.',
        ]);
    }
}
