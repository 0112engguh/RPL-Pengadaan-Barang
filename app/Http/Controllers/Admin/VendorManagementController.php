<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\VendorStatusNotificationMail;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorRegistration;
use App\Models\VendorRegistrationDocument;
use App\Models\VendorRegistrationHistory;
use App\Support\Recorder;
use App\Support\Workflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class VendorManagementController extends Controller
{
    public function index(Request $request): Response
    {
        $query = VendorRegistration::query();

        // Search: nama perusahaan, no reg, pic, email
        if ($search = $request->query('q')) {
            $query->search($search);
        }

        // Filter status
        if ($status = $request->query('status')) {
            $query->status($status);
        }

        // Filter tanggal pendaftaran
        if ($dateFrom = $request->query('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo = $request->query('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $registrations = $query->latest()
            ->paginate(10)
            ->withQueryString()
            ->through(fn ($reg) => [
                'id' => $reg->id,
                'registration_number' => $reg->registration_number,
                'company_name' => $reg->company_name,
                'company_email' => $reg->company_email,
                'business_type' => $reg->business_type,
                'pic_name' => $reg->pic_name,
                'pic_email' => $reg->pic_email,
                'status' => $reg->status,
                'status_label' => VendorRegistration::statusLabel($reg->status),
                'is_email_verified' => $reg->isEmailVerified(),
                'created_at' => $reg->created_at?->format('d M Y H:i'),
            ]);

        return Inertia::render('Admin/VendorManagement/Index', [
            'registrations' => $registrations,
            'filters' => $request->only('q', 'status', 'date_from', 'date_to'),
            'statuses' => VendorRegistration::STATUSES,
        ]);
    }

    public function show(VendorRegistration $vendorRegistration): Response
    {
        $vendorRegistration->load([
            'documents',
            'histories.user',
            'reviewer',
            'approvedVendor',
            'approvedUser',
        ]);

        return Inertia::render('Admin/VendorManagement/Show', [
            'registration' => [
                'id' => $vendorRegistration->id,
                'registration_number' => $vendorRegistration->registration_number,
                'company_name' => $vendorRegistration->company_name,
                'business_type' => $vendorRegistration->business_type,
                'npwp' => $vendorRegistration->npwp,
                'nib' => $vendorRegistration->nib,
                'company_email' => $vendorRegistration->company_email,
                'company_phone' => $vendorRegistration->company_phone,
                'address' => $vendorRegistration->address,
                'website' => $vendorRegistration->website,
                'pic_name' => $vendorRegistration->pic_name,
                'pic_position' => $vendorRegistration->pic_position,
                'pic_email' => $vendorRegistration->pic_email,
                'pic_phone' => $vendorRegistration->pic_phone,
                'status' => $vendorRegistration->status,
                'status_label' => VendorRegistration::statusLabel($vendorRegistration->status),
                'email_verified_at' => $vendorRegistration->email_verified_at?->format('d M Y H:i'),
                'is_email_verified' => $vendorRegistration->isEmailVerified(),
                'revision_notes' => $vendorRegistration->revision_notes,
                'rejection_reason' => $vendorRegistration->rejection_reason,
                'reviewed_by' => $vendorRegistration->reviewer?->name,
                'reviewed_at' => $vendorRegistration->reviewed_at?->format('d M Y H:i'),
                'approved_vendor' => $vendorRegistration->approvedVendor ? [
                    'id' => $vendorRegistration->approvedVendor->id,
                    'code' => $vendorRegistration->approvedVendor->code,
                    'name' => $vendorRegistration->approvedVendor->name,
                ] : null,
                'approved_user' => $vendorRegistration->approvedUser ? [
                    'id' => $vendorRegistration->approvedUser->id,
                    'name' => $vendorRegistration->approvedUser->name,
                    'email' => $vendorRegistration->approvedUser->email,
                ] : null,
                'created_at' => $vendorRegistration->created_at?->format('d M Y H:i'),
                'documents' => $vendorRegistration->documents->map(fn ($doc) => [
                    'id' => $doc->id,
                    'document_type' => $doc->document_type,
                    'type_label' => $doc->typeLabel(),
                    'file_name' => $doc->file_name,
                    'file_size' => $doc->formattedSize(),
                    'mime_type' => $doc->mime_type,
                    'download_url' => route('admin.vendor-management.document.download', $doc->id),
                ]),
                'histories' => $vendorRegistration->histories->map(fn ($h) => [
                    'id' => $h->id,
                    'action' => $h->action,
                    'action_label' => $h->actionLabel(),
                    'status_before' => $h->status_before,
                    'status_after' => $h->status_after,
                    'user_name' => $h->user?->name ?? 'Sistem / Mandiri',
                    'note' => $h->note,
                    'created_at' => $h->created_at?->format('d M Y H:i'),
                ]),
            ],
        ]);
    }

    public function approve(Request $request, VendorRegistration $vendorRegistration)
    {
        if ($vendorRegistration->isApproved()) {
            return back()->with('error', 'Pendaftaran ini sudah disetujui sebelumnya.');
        }

        DB::transaction(function () use ($vendorRegistration) {
            // 1. Buat data Vendor
            $vendorCode = Recorder::number('vendor_prefix', 'VND', Vendor::class, 'code');
            $vendor = Vendor::create([
                'code' => $vendorCode,
                'name' => $vendorRegistration->company_name,
                'contact_person' => $vendorRegistration->pic_name,
                'phone' => $vendorRegistration->company_phone,
                'email' => $vendorRegistration->company_email,
                'address' => $vendorRegistration->address,
                'notes' => "Terdaftar melalui Registrasi Mandiri No: {$vendorRegistration->registration_number} (NIB: {$vendorRegistration->nib}, NPWP: {$vendorRegistration->npwp})",
                'is_active' => true,
            ]);

            // 2. Buat akun User dengan role vendor
            $user = User::create([
                'name' => $vendorRegistration->pic_name,
                'email' => $vendorRegistration->pic_email,
                'password' => $vendorRegistration->pic_password, // sudah di-hash saat registrasi
                'role' => 'vendor',
                'vendor_id' => $vendor->id,
                'phone' => $vendorRegistration->pic_phone,
                'email_verified_at' => $vendorRegistration->email_verified_at ?? now(),
                'is_active' => true,
            ]);

            // 3. Update status registrasi
            $oldStatus = $vendorRegistration->status;
            $vendorRegistration->update([
                'status' => VendorRegistration::STATUS_APPROVED,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'approved_vendor_id' => $vendor->id,
                'approved_user_id' => $user->id,
            ]);

            // 4. Catat riwayat
            VendorRegistrationHistory::create([
                'vendor_registration_id' => $vendorRegistration->id,
                'user_id' => Auth::id(),
                'action' => 'approved',
                'status_before' => $oldStatus,
                'status_after' => VendorRegistration::STATUS_APPROVED,
                'note' => "Pendaftaran disetujui oleh " . Auth::user()->name . ". Vendor ID: {$vendor->code}, User ID: {$user->email}.",
            ]);

            // 5. Log activity
            Recorder::log('vendor_registration_approved', "Registrasi vendor {$vendorRegistration->company_name} ({$vendorRegistration->registration_number}) disetujui.", $vendorRegistration);
        });

        // Kirim email notifikasi
        try {
            $loginUrl = route('login');
            Mail::to($vendorRegistration->pic_email)->send(
                new VendorStatusNotificationMail($vendorRegistration, 'approved', null, $loginUrl)
            );
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->route('admin.vendor-management.show', $vendorRegistration->id)
            ->with('success', 'Pendaftaran vendor berhasil disetujui! Akun portal vendor telah aktif.');
    }

    public function requestRevision(Request $request, VendorRegistration $vendorRegistration)
    {
        $validated = $request->validate([
            'revision_notes' => ['required', 'string', 'max:1000'],
        ], [
            'revision_notes.required' => 'Catatan revisi wajib diisi untuk memberi tahu vendor bagian mana yang harus diperbaiki.',
        ]);

        $oldStatus = $vendorRegistration->status;

        DB::transaction(function () use ($vendorRegistration, $validated, $oldStatus) {
            $vendorRegistration->update([
                'status' => VendorRegistration::STATUS_REVISION_REQUIRED,
                'revision_notes' => $validated['revision_notes'],
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            VendorRegistrationHistory::create([
                'vendor_registration_id' => $vendorRegistration->id,
                'user_id' => Auth::id(),
                'action' => 'revision_requested',
                'status_before' => $oldStatus,
                'status_after' => VendorRegistration::STATUS_REVISION_REQUIRED,
                'note' => "Permintaan revisi: " . $validated['revision_notes'],
            ]);

            Recorder::log('vendor_registration_revision', "Permintaan revisi dikirim ke vendor {$vendorRegistration->company_name} ({$vendorRegistration->registration_number}).", $vendorRegistration);
        });

        // Kirim email notifikasi revisi
        try {
            $revisionUrl = route('vendor-registration.revision', ['registrationNumber' => $vendorRegistration->registration_number]);
            Mail::to($vendorRegistration->pic_email)->send(
                new VendorStatusNotificationMail($vendorRegistration, 'revision_required', $validated['revision_notes'], $revisionUrl)
            );
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->route('admin.vendor-management.show', $vendorRegistration->id)
            ->with('success', 'Permintaan revisi berhasil dikirim ke vendor.');
    }

    public function reject(Request $request, VendorRegistration $vendorRegistration)
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $oldStatus = $vendorRegistration->status;

        DB::transaction(function () use ($vendorRegistration, $validated, $oldStatus) {
            $vendorRegistration->update([
                'status' => VendorRegistration::STATUS_REJECTED,
                'rejection_reason' => $validated['rejection_reason'],
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            VendorRegistrationHistory::create([
                'vendor_registration_id' => $vendorRegistration->id,
                'user_id' => Auth::id(),
                'action' => 'rejected',
                'status_before' => $oldStatus,
                'status_after' => VendorRegistration::STATUS_REJECTED,
                'note' => "Pendaftaran ditolak dengan alasan: " . $validated['rejection_reason'],
            ]);

            Recorder::log('vendor_registration_rejected', "Pendaftaran vendor {$vendorRegistration->company_name} ({$vendorRegistration->registration_number}) ditolak.", $vendorRegistration);
        });

        // Kirim email notifikasi penolakan
        try {
            Mail::to($vendorRegistration->pic_email)->send(
                new VendorStatusNotificationMail($vendorRegistration, 'rejected', $validated['rejection_reason'])
            );
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->route('admin.vendor-management.show', $vendorRegistration->id)
            ->with('success', 'Pendaftaran vendor telah ditolak.');
    }

    public function downloadDocument(VendorRegistrationDocument $document)
    {
        if (! Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'File dokumen tidak ditemukan.');
        }

        return Storage::disk('local')->download($document->file_path, $document->file_name);
    }
}
