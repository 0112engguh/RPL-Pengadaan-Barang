<?php

namespace App\Http\Controllers;

use App\Models\VendorRegistration;
use App\Models\VendorRegistrationDocument;
use App\Models\VendorRegistrationHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class VendorRevisionController extends Controller
{
    public function show(string $registrationNumber, Request $request): Response
    {
        $email = $request->query('email');

        $registration = VendorRegistration::with('documents')
            ->where('registration_number', $registrationNumber)
            ->firstOrFail();

        // Validasi keamanan: hanya boleh diakses jika status memang revision_required
        if (! $registration->isRevisionRequired()) {
            return redirect()->route('vendor-registration.status', [
                'number' => $registration->registration_number,
                'email' => $registration->company_email,
            ])->with('error', 'Pendaftaran ini tidak dalam status memerlukan revisi.');
        }

        // Simpan sesi izin lihat dokumen
        session(['verified_vreg_id' => $registration->id]);

        return Inertia::render('VendorRegistration/Revision', [
            'registration' => [
                'id' => $registration->id,
                'registration_number' => $registration->registration_number,
                'company_name' => $registration->company_name,
                'business_type' => $registration->business_type,
                'npwp' => $registration->npwp,
                'nib' => $registration->nib,
                'company_email' => $registration->company_email,
                'company_phone' => $registration->company_phone,
                'address' => $registration->address,
                'website' => $registration->website,
                'pic_name' => $registration->pic_name,
                'pic_position' => $registration->pic_position,
                'pic_email' => $registration->pic_email,
                'pic_phone' => $registration->pic_phone,
                'revision_notes' => $registration->revision_notes,
                'documents' => $registration->documents->map(fn ($d) => [
                    'id' => $d->id,
                    'document_type' => $d->document_type,
                    'type_label' => $d->typeLabel(),
                    'file_name' => $d->file_name,
                    'file_size' => $d->formattedSize(),
                ]),
            ],
        ]);
    }

    public function submit(Request $request, string $registrationNumber)
    {
        $registration = VendorRegistration::where('registration_number', $registrationNumber)->firstOrFail();

        if (! $registration->isRevisionRequired()) {
            return redirect()->route('vendor-registration.status', [
                'number' => $registration->registration_number,
                'email' => $registration->company_email,
            ])->with('error', 'Status pendaftaran ini tidak memerlukan revisi.');
        }

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'business_type' => ['required', 'string', 'in:PT,CV,UD,Perorangan,Lainnya'],
            'company_email' => ['required', 'email', 'max:255'],
            'company_phone' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:1000'],
            'website' => ['nullable', 'string', 'max:255'],
            'pic_name' => ['required', 'string', 'max:255'],
            'pic_position' => ['required', 'string', 'max:255'],
            'pic_phone' => ['required', 'string', 'max:50'],
            'revision_reply' => ['nullable', 'string', 'max:1000'],

            // Dokumen baru (opsional saat revisi, jika tidak diupload maka tetap pakai yang lama)
            'nib_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'npwp_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'company_profile_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'certificate_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        DB::transaction(function () use ($validated, $request, $registration) {
            $registration->update([
                'company_name' => $validated['company_name'],
                'business_type' => $validated['business_type'],
                'company_email' => $validated['company_email'],
                'company_phone' => $validated['company_phone'],
                'address' => $validated['address'],
                'website' => $validated['website'] ?? null,
                'pic_name' => $validated['pic_name'],
                'pic_position' => $validated['pic_position'],
                'pic_phone' => $validated['pic_phone'],
                'status' => VendorRegistration::STATUS_PENDING, // status kembali menjadi pending untuk diperiksa ulang
            ]);

            // Cek file pengganti
            $fileInputs = [
                'nib' => $request->file('nib_file'),
                'npwp' => $request->file('npwp_file'),
                'company_profile' => $request->file('company_profile_file'),
                'certificate' => $request->file('certificate_file'),
            ];

            foreach ($fileInputs as $type => $newFile) {
                if ($newFile) {
                    // Cari file lama jika ada dan hapus
                    $oldDoc = $registration->documents()->where('document_type', $type)->first();
                    if ($oldDoc) {
                        if (Storage::disk('local')->exists($oldDoc->file_path)) {
                            Storage::disk('local')->delete($oldDoc->file_path);
                        }
                        $oldDoc->delete();
                    }

                    $path = $newFile->store("vendor_documents/{$registration->id}", 'local');
                    VendorRegistrationDocument::create([
                        'vendor_registration_id' => $registration->id,
                        'document_type' => $type,
                        'file_name' => $newFile->getClientOriginalName(),
                        'file_path' => $path,
                        'file_size' => $newFile->getSize(),
                        'mime_type' => $newFile->getClientMimeType() ?: 'application/octet-stream',
                    ]);
                }
            }

            VendorRegistrationHistory::create([
                'vendor_registration_id' => $registration->id,
                'action' => 'revision_submitted',
                'status_before' => VendorRegistration::STATUS_REVISION_REQUIRED,
                'status_after' => VendorRegistration::STATUS_PENDING,
                'note' => $validated['revision_reply'] ? 'Perbaikan dikirim: ' . $validated['revision_reply'] : 'Data dan/atau dokumen revisi telah dikirimkan ulang.',
            ]);
        });

        return redirect()->route('vendor-registration.status', [
            'number' => $registration->registration_number,
            'email' => $registration->company_email,
        ])->with('success', 'Data revisi berhasil dikirim! Menunggu peninjauan kembali oleh Super Admin.');
    }
}
