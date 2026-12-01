<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class AuthenticatedSessionController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Auth/Login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt([...$credentials, 'is_active' => true], $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password salah, atau akun Anda tidak aktif.',
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::user();
        if ($user->isVendor() && $user->vendor_id) {
            $registration = \App\Models\VendorRegistration::where('approved_vendor_id', $user->vendor_id)->first();
            if ($registration && $registration->status !== \App\Models\VendorRegistration::STATUS_APPROVED) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                throw ValidationException::withMessages([
                    'email' => 'Pendaftaran vendor Anda saat ini berstatus "' . \App\Models\VendorRegistration::statusLabel($registration->status) . '" dan belum dapat mengakses portal vendor.',
                ]);
            }
        }

        return redirect()->intended($this->dashboardRoute());
    }

    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    protected function dashboardRoute(): string
    {
        return match (Auth::user()->role) {
            'super_admin' => route('admin.dashboard'),
            'approver' => route('approver.dashboard'),
            'procurement' => route('procurement.dashboard'),
            'vendor' => route('vendor.dashboard'),
            default => route('staff.dashboard'),
        };
    }
}
