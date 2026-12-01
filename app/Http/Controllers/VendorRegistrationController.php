<?php

namespace App\Http\Controllers;

use App\Mail\VendorVerificationMail;
use App\Models\VendorRegistration;
use App\Models\VendorRegistrationDocument;
use App\Models\VendorRegistrationHistory;
use App\Support\Recorder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class VendorRegistrationController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('VendorRegistration/Register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            // Step 1: Data Perusahaan
            'company_name' => ['required', 'string', 'max:255'],
            'business_type' => ['required', 'string', 'in:PT,CV,UD,Perorangan,Lainnya'],
            'npwp' => ['required', 'string', 'max:30', 'unique:vendor_registrations,npwp'],
            'nib' => ['required', 'string', 'max:30', 'unique:vendor_registrations,nib'],
            'company_email' => ['required', 'email', 'max:255'],
            'company_phone' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:1000'],
            'website' => ['nullable', 'string', 'max:255'],

            // Step 2: Data PIC
            'pic_name' => ['required', 'string', 'max:255'],
            'pic_position' => ['required', 'string', 'max:255'],
            'pic_email' => ['required', 'email', 'max:255', 'unique:users,email', 'unique:vendor_registrations,pic_email'],
            'pic_phone' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],

            // Step 3: Dokumen
            'nib_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'npwp_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'company_profile_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'certificate_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],

            // Step 4: Konfirmasi
            'terms_agreed' => ['accepted'],
        ], [
            'terms_agreed.accepted' => 'Anda harus menyetujui syarat dan ketentuan pendaftaran vendor.',
            'npwp.unique' => 'Nomor NPWP ini sudah terdaftar dalam sistem.',
            'nib.unique' => 'Nomor NIB ini sudah terdaftar dalam sistem.',
            'pic_email.unique' => 'Email PIC ini sudah terdaftar sebagai pengguna atau pendaftaran lain.',
            'nib_file.required' => 'Dokumen NIB wajib diunggah.',
            'npwp_file.required' => 'Dokumen NPWP wajib diunggah.',
            'nib_file.max' => 'Ukuran file NIB maksimal 5 MB.',
            'npwp_file.max' => 'Ukuran file NPWP maksimal 5 MB.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal terdiri dari 8 karakter.',
        ]);

        $registrationNumber = Recorder::number('vendor_reg_prefix', 'VREG', VendorRegistration::class, 'registration_number');
        $verificationToken = Str::random(60);

        $registration = DB::transaction(function () use ($validated, $request, $registrationNumber, $verificationToken) {
            $reg = VendorRegistration::create([
                'registration_number' => $registrationNumber,
                'company_name' => $validated['company_name'],
                'business_type' => $validated['business_type'],
                'npwp' => $validated['npwp'],
                'nib' => $validated['nib'],
                'company_email' => $validated['company_email'],
                'company_phone' => $validated['company_phone'],
                'address' => $validated['address'],
                'website' => $validated['website'] ?? null,
                'pic_name' => $validated['pic_name'],
                'pic_position' => $validated['pic_position'],
                'pic_email' => $validated['pic_email'],
                'pic_phone' => $validated['pic_phone'],
                'pic_password' => Hash::make($validated['password']),
                'status' => VendorRegistration::STATUS_PENDING,
                'verification_token' => $verificationToken,
            ]);

            // Simpan Dokumen
            $documentsToSave = [
                'nib' => $request->file('nib_file'),
                'npwp' => $request->file('npwp_file'),
                'company_profile' => $request->file('company_profile_file'),
                'certificate' => $request->file('certificate_file'),
            ];

            foreach ($documentsToSave as $type => $file) {
                if ($file) {
                    $path = $file->store("vendor_documents/{$reg->id}", 'local');
                    VendorRegistrationDocument::create([
                        'vendor_registration_id' => $reg->id,
                        'document_type' => $type,
                        'file_name' => $file->getClientOriginalName(),
                        'file_path' => $path,
                        'file_size' => $file->getSize(),
                        'mime_type' => $file->getClientMimeType() ?: 'application/octet-stream',
                    ]);
                }
            }

            // Catat riwayat awal
            VendorRegistrationHistory::create([
                'vendor_registration_id' => $reg->id,
                'action' => 'submitted',
                'status_before' => null,
                'status_after' => VendorRegistration::STATUS_PENDING,
                'note' => 'Pendaftaran vendor mandiri diajukan oleh PIC.',
            ]);

            return $reg;
        });

        // Kirim email verifikasi
        try {
            $verificationUrl = route('vendor-registration.verify', ['token' => $verificationToken]);
            Mail::to($registration->pic_email)->send(new VendorVerificationMail($registration, $verificationUrl));
        } catch (\Throwable $e) {
            // Log mail sending error without breaking the user registration
            report($e);
        }

        return redirect()->route('vendor-registration.success', ['number' => $registration->registration_number])
            ->with('success', 'Pendaftaran berhasil dikirim! Silakan periksa email Anda untuk verifikasi.');
    }

    public function success(Request $request): Response
    {
        $number = $request->query('number');
        $registration = null;

        if ($number) {
            $registration = VendorRegistration::where('registration_number', $number)->first();
        }

        return Inertia::render('VendorRegistration/Success', [
            'registration' => $registration ? [
                'registration_number' => $registration->registration_number,
                'company_name' => $registration->company_name,
                'pic_name' => $registration->pic_name,
                'pic_email' => $registration->pic_email,
                'is_email_verified' => $registration->isEmailVerified(),
            ] : null,
        ]);
    }

    public function verifyEmail(string $token)
    {
        $registration = VendorRegistration::where('verification_token', $token)->first();

        if (! $registration) {
            return redirect()->route('vendor-registration.status')
                ->with('error', 'Tautan verifikasi email tidak valid atau sudah kedaluwarsa.');
        }

        if (! $registration->isEmailVerified()) {
            DB::transaction(function () use ($registration) {
                $registration->update([
                    'email_verified_at' => now(),
                    'verification_token' => null,
                ]);

                VendorRegistrationHistory::create([
                    'vendor_registration_id' => $registration->id,
                    'action' => 'email_verified',
                    'status_before' => $registration->status,
                    'status_after' => $registration->status,
                    'note' => 'Email PIC berhasil diverifikasi.',
                ]);
            });
        }

        return redirect()->route('vendor-registration.status', [
            'number' => $registration->registration_number,
            'email' => $registration->company_email,
        ])->with('success', 'Email berhasil diverifikasi! Pendaftaran Anda sedang dalam antrean pemeriksaan.');
    }

    public function status(Request $request): Response
    {
        $regNumber = $request->query('number');
        $email = $request->query('email');
        $result = null;

        if ($regNumber && $email) {
            $reg = VendorRegistration::with(['documents', 'histories.user'])
                ->where('registration_number', $regNumber)
                ->where(function ($q) use ($email) {
                    $q->where('company_email', $email)
                        ->orWhere('pic_email', $email);
                })
                ->first();

            if ($reg) {
                $result = $this->transformRegistrationDetail($reg);
            }
        }

        return Inertia::render('VendorRegistration/Status', [
            'initialRegistration' => $result,
            'initialFilters' => [
                'number' => $regNumber ?? '',
                'email' => $email ?? '',
            ],
        ]);
    }

    public function checkStatus(Request $request)
    {
        $request->validate([
            'registration_number' => ['required', 'string'],
            'email' => ['required', 'email'],
        ], [
            'registration_number.required' => 'Nomor registrasi wajib diisi.',
            'email.required' => 'Email perusahaan atau email PIC wajib diisi.',
        ]);

        $reg = VendorRegistration::with(['documents', 'histories.user'])
            ->where('registration_number', $request->registration_number)
            ->where(function ($q) use ($request) {
                $q->where('company_email', $request->email)
                    ->orWhere('pic_email', $request->email);
            })
            ->first();

        if (! $reg) {
            return back()->with('error', 'Data pendaftaran tidak ditemukan. Pastikan nomor registrasi dan email sesuai.');
        }

        return redirect()->route('vendor-registration.status', [
            'number' => $reg->registration_number,
            'email' => $request->email,
        ]);
    }

    public function downloadDocument(VendorRegistrationDocument $document)
    {
        // Otorisasi:
        // 1. Super Admin boleh download
        // 2. Vendor user yang sudah diapprove dari registrasi ini boleh download
        $user = auth()->user();
        $isAuthorized = false;

        if ($user && ($user->isSuperAdmin() || ($user->isVendor() && $user->vendor_id === $document->registration?->approved_vendor_id))) {
            $isAuthorized = true;
        }

        // Atau vendor sedang melihat status via token session (misal jika ada)
        if (! $isAuthorized) {
            // Bisa cek apakah ada session token status
            if (session('verified_vreg_id') === $document->vendor_registration_id) {
                $isAuthorized = true;
            }
        }

        if (! $isAuthorized) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengunduh dokumen ini.');
        }

        if (! Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'File dokumen tidak ditemukan pada penyimpanan.');
        }

        return Storage::disk('local')->download($document->file_path, $document->file_name);
    }

    private function transformRegistrationDetail(VendorRegistration $reg): array
    {
        // Simpan sesi izin lihat dokumen untuk halaman status
        session(['verified_vreg_id' => $reg->id]);

        return [
            'id' => $reg->id,
            'registration_number' => $reg->registration_number,
            'company_name' => $reg->company_name,
            'business_type' => $reg->business_type,
            'npwp' => $reg->npwp,
            'nib' => $reg->nib,
            'company_email' => $reg->company_email,
            'company_phone' => $reg->company_phone,
            'address' => $reg->address,
            'website' => $reg->website,
            'pic_name' => $reg->pic_name,
            'pic_position' => $reg->pic_position,
            'pic_email' => $reg->pic_email,
            'pic_phone' => $reg->pic_phone,
            'status' => $reg->status,
            'status_label' => VendorRegistration::statusLabel($reg->status),
            'email_verified_at' => $reg->email_verified_at?->format('d M Y H:i'),
            'is_email_verified' => $reg->isEmailVerified(),
            'revision_notes' => $reg->revision_notes,
            'rejection_reason' => $reg->rejection_reason,
            'created_at' => $reg->created_at?->format('d M Y H:i'),
            'documents' => $reg->documents->map(fn ($doc) => [
                'id' => $doc->id,
                'document_type' => $doc->document_type,
                'type_label' => $doc->typeLabel(),
                'file_name' => $doc->file_name,
                'file_size' => $doc->formattedSize(),
                'download_url' => route('vendor-registration.document.download', $doc->id),
            ]),
            'histories' => $reg->histories->map(fn ($h) => [
                'id' => $h->id,
                'action' => $h->action,
                'action_label' => $h->actionLabel(),
                'status_after' => $h->status_after,
                'user_name' => $h->user?->name ?? 'Sistem / Mandiri',
                'note' => $h->note,
                'created_at' => $h->created_at?->format('d M Y H:i'),
            ]),
        ];
    }
}
