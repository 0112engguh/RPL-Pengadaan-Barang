<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorRegistration;
use App\Models\VendorRegistrationDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VendorRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Mail::fake();
    }

    public function test_1_vendor_registration_succeeds()
    {
        $unique = time();
        $response = $this->post(route('vendor-registration.store'), [
            'company_name' => 'PT Mitra Sejahtera ' . $unique,
            'business_type' => 'PT',
            'npwp' => 'NPWP-' . $unique,
            'nib' => 'NIB-' . $unique,
            'company_email' => "mitra{$unique}@company.local",
            'company_phone' => '08123456789',
            'address' => 'Jl. Merdeka No. 45 Jakarta',
            'website' => 'https://mitrasejahtera.local',
            'pic_name' => 'Budi Santoso',
            'pic_position' => 'Direktur Operasional',
            'pic_email' => "budi{$unique}@company.local",
            'pic_phone' => '08198765432',
            'password' => 'secret12345',
            'password_confirmation' => 'secret12345',
            'nib_file' => UploadedFile::fake()->create('nib.pdf', 500, 'application/pdf'),
            'npwp_file' => UploadedFile::fake()->create('npwp.jpg', 300, 'image/jpeg'),
            'terms_agreed' => '1',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        $this->assertDatabaseHas('vendor_registrations', [
            'npwp' => 'NPWP-' . $unique,
            'nib' => 'NIB-' . $unique,
            'status' => 'pending',
        ]);

        $reg = VendorRegistration::where('npwp', 'NPWP-' . $unique)->first();
        $this->assertNotNull($reg);
        $this->assertNotNull($reg->verification_token);
        $this->assertCount(2, $reg->documents);
    }

    public function test_2_duplicate_email_is_rejected()
    {
        $unique = time();
        User::create([
            'name' => 'Existing Admin',
            'email' => 'admin@sipbarang.local',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $response = $this->post(route('vendor-registration.store'), [
            'company_name' => 'PT Duplikat Email',
            'business_type' => 'PT',
            'npwp' => 'NPWP-DUP-EMAIL-' . $unique,
            'nib' => 'NIB-DUP-EMAIL-' . $unique,
            'company_email' => 'admin@sipbarang.local',
            'company_phone' => '08123456789',
            'address' => 'Jl. Alamat',
            'pic_name' => 'Budi',
            'pic_position' => 'Direktur',
            'pic_email' => 'admin@sipbarang.local', // duplicate of super_admin
            'pic_phone' => '08123456789',
            'password' => 'secret12345',
            'password_confirmation' => 'secret12345',
            'nib_file' => UploadedFile::fake()->create('nib.pdf', 500, 'application/pdf'),
            'npwp_file' => UploadedFile::fake()->create('npwp.jpg', 300, 'image/jpeg'),
            'terms_agreed' => '1',
        ]);

        $response->assertSessionHasErrors(['pic_email']);
    }

    public function test_3_duplicate_npwp_or_nib_is_rejected()
    {
        $unique = time();
        // Buat registrasi pertama
        $reg = VendorRegistration::create([
            'registration_number' => 'VREG-TEST-' . $unique,
            'company_name' => 'PT Asli',
            'business_type' => 'PT',
            'npwp' => 'NPWP-TEST-UNIQUE-' . $unique,
            'nib' => 'NIB-TEST-UNIQUE-' . $unique,
            'company_email' => "asli{$unique}@company.local",
            'company_phone' => '08123456789',
            'address' => 'Jl. Asli',
            'pic_name' => 'Budi',
            'pic_position' => 'Direktur',
            'pic_email' => "asli{$unique}@company.local",
            'pic_phone' => '08123456789',
            'pic_password' => Hash::make('password'),
            'status' => 'pending',
        ]);

        // Coba registrasi kedua dengan NPWP sama
        $response = $this->post(route('vendor-registration.store'), [
            'company_name' => 'PT Duplikat NPWP',
            'business_type' => 'PT',
            'npwp' => 'NPWP-TEST-UNIQUE-' . $unique, // duplicate!
            'nib' => 'NIB-BARU-' . $unique,
            'company_email' => "beda{$unique}@company.local",
            'company_phone' => '08123456789',
            'address' => 'Jl. Beda',
            'pic_name' => 'Andi',
            'pic_position' => 'Manager',
            'pic_email' => "andi{$unique}@company.local",
            'pic_phone' => '08123456789',
            'password' => 'secret12345',
            'password_confirmation' => 'secret12345',
            'nib_file' => UploadedFile::fake()->create('nib.pdf', 500, 'application/pdf'),
            'npwp_file' => UploadedFile::fake()->create('npwp.jpg', 300, 'image/jpeg'),
            'terms_agreed' => '1',
        ]);

        $response->assertSessionHasErrors(['npwp']);
    }

    public function test_4_vendor_can_verify_email()
    {
        $unique = time();
        $token = 'test-token-' . $unique;
        $reg = VendorRegistration::create([
            'registration_number' => 'VREG-VERIF-' . $unique,
            'company_name' => 'PT Verifikasi',
            'business_type' => 'PT',
            'npwp' => 'NPWP-V-' . $unique,
            'nib' => 'NIB-V-' . $unique,
            'company_email' => "verif{$unique}@company.local",
            'company_phone' => '08123456789',
            'address' => 'Jl. Verif',
            'pic_name' => 'Budi',
            'pic_position' => 'Direktur',
            'pic_email' => "verif{$unique}@company.local",
            'pic_phone' => '08123456789',
            'pic_password' => Hash::make('password'),
            'status' => 'pending',
            'verification_token' => $token,
        ]);

        $this->assertNull($reg->email_verified_at);

        $response = $this->get(route('vendor-registration.verify', ['token' => $token]));
        $response->assertRedirect();

        $reg->refresh();
        $this->assertNotNull($reg->email_verified_at);
        $this->assertTrue($reg->isEmailVerified());
    }

    public function test_5_pending_vendor_cannot_access_portal_transactions()
    {
        // Unapproved vendor registration does not have an active login
        // If a pending user somehow tries to log in, AuthenticatedSessionController blocks them
        $unique = time();
        $vendor = Vendor::create([
            'code' => 'VND-PENDING-' . $unique,
            'name' => 'PT Pending',
            'is_active' => true,
        ]);

        $user = User::create([
            'name' => 'User Pending',
            'email' => "pending{$unique}@vendor.local",
            'password' => Hash::make('password'),
            'role' => 'vendor',
            'vendor_id' => $vendor->id,
            'is_active' => true,
        ]);

        VendorRegistration::create([
            'registration_number' => 'VREG-P-' . $unique,
            'company_name' => 'PT Pending',
            'business_type' => 'PT',
            'npwp' => 'NPWP-P-' . $unique,
            'nib' => 'NIB-P-' . $unique,
            'company_email' => "pending{$unique}@vendor.local",
            'company_phone' => '08123456789',
            'address' => 'Jl. Pending',
            'pic_name' => 'User Pending',
            'pic_position' => 'Direktur',
            'pic_email' => "pending{$unique}@vendor.local",
            'pic_phone' => '08123456789',
            'pic_password' => Hash::make('password'),
            'status' => 'pending', // NOT approved
            'approved_vendor_id' => $vendor->id,
        ]);

        $response = $this->post('/login', [
            'email' => "pending{$unique}@vendor.local",
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    public function test_6_super_admin_can_view_vendor_registrations()
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@sipbarang.local',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.vendor-management.index'));
        $response->assertStatus(200);
    }

    public function test_7_super_admin_can_approve_vendor()
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@sipbarang.local',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);
        $unique = time();

        $reg = VendorRegistration::create([
            'registration_number' => 'VREG-APP-' . $unique,
            'company_name' => 'PT Calon Vendor ' . $unique,
            'business_type' => 'PT',
            'npwp' => 'NPWP-APP-' . $unique,
            'nib' => 'NIB-APP-' . $unique,
            'company_email' => "calon{$unique}@company.local",
            'company_phone' => '08123456789',
            'address' => 'Jl. Calon No. 1',
            'pic_name' => 'Eko Prasetyo',
            'pic_position' => 'Direktur Utama',
            'pic_email' => "eko{$unique}@company.local",
            'pic_phone' => '08123456789',
            'pic_password' => Hash::make('password123'),
            'status' => 'pending',
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($admin)
            ->post(route('admin.vendor-management.approve', $reg->id));

        $response->assertRedirect();
        $reg->refresh();

        $this->assertEquals('approved', $reg->status);
        $this->assertNotNull($reg->approved_vendor_id);
        $this->assertNotNull($reg->approved_user_id);

        // Pastikan akun user vendor terbuat
        $approvedUser = User::find($reg->approved_user_id);
        $this->assertNotNull($approvedUser);
        $this->assertEquals('vendor', $approvedUser->role);
        $this->assertEquals($reg->approved_vendor_id, $approvedUser->vendor_id);
    }

    public function test_8_super_admin_can_request_revision()
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@sipbarang.local',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);
        $unique = time();

        $reg = VendorRegistration::create([
            'registration_number' => 'VREG-REV-' . $unique,
            'company_name' => 'PT Minta Revisi ' . $unique,
            'business_type' => 'CV',
            'npwp' => 'NPWP-REV-' . $unique,
            'nib' => 'NIB-REV-' . $unique,
            'company_email' => "rev{$unique}@company.local",
            'company_phone' => '08123456789',
            'address' => 'Jl. Revisi',
            'pic_name' => 'Budi',
            'pic_position' => 'Direktur',
            'pic_email' => "rev{$unique}@company.local",
            'pic_phone' => '08123456789',
            'pic_password' => Hash::make('password'),
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)
            ->post(route('admin.vendor-management.revision', $reg->id), [
                'revision_notes' => 'Tolong lampirkan NIB terbaru dan perbaiki alamat kantor.',
            ]);

        $response->assertRedirect();
        $reg->refresh();

        $this->assertEquals('revision_required', $reg->status);
        $this->assertEquals('Tolong lampirkan NIB terbaru dan perbaiki alamat kantor.', $reg->revision_notes);
    }

    public function test_9_super_admin_can_reject_vendor()
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@sipbarang.local',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);
        $unique = time();

        $reg = VendorRegistration::create([
            'registration_number' => 'VREG-REJ-' . $unique,
            'company_name' => 'PT Ditolak ' . $unique,
            'business_type' => 'UD',
            'npwp' => 'NPWP-REJ-' . $unique,
            'nib' => 'NIB-REJ-' . $unique,
            'company_email' => "rej{$unique}@company.local",
            'company_phone' => '08123456789',
            'address' => 'Jl. Tolak',
            'pic_name' => 'Budi',
            'pic_position' => 'Direktur',
            'pic_email' => "rej{$unique}@company.local",
            'pic_phone' => '08123456789',
            'pic_password' => Hash::make('password'),
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)
            ->post(route('admin.vendor-management.reject', $reg->id), [
                'rejection_reason' => 'NPWP tidak valid setelah dilakukan pengecekan sistem DJP.',
            ]);

        $response->assertRedirect();
        $reg->refresh();

        $this->assertEquals('rejected', $reg->status);
        $this->assertEquals('NPWP tidak valid setelah dilakukan pengecekan sistem DJP.', $reg->rejection_reason);
    }

    public function test_10_vendor_can_resubmit_after_revision()
    {
        $unique = time();

        $reg = VendorRegistration::create([
            'registration_number' => 'VREG-RESUB-' . $unique,
            'company_name' => 'PT Revisi Kirim Ulang ' . $unique,
            'business_type' => 'PT',
            'npwp' => 'NPWP-RESUB-' . $unique,
            'nib' => 'NIB-RESUB-' . $unique,
            'company_email' => "resub{$unique}@company.local",
            'company_phone' => '08123456789',
            'address' => 'Jl. Alamat Lama',
            'pic_name' => 'PIC Lama',
            'pic_position' => 'Direktur',
            'pic_email' => "resub{$unique}@company.local",
            'pic_phone' => '08123456789',
            'pic_password' => Hash::make('password'),
            'status' => 'revision_required',
            'revision_notes' => 'Perbaiki alamat kantor.',
        ]);

        $response = $this->post(route('vendor-registration.revision.submit', $reg->registration_number), [
            'company_name' => 'PT Revisi Kirim Ulang ' . $unique,
            'business_type' => 'PT',
            'company_email' => "resub{$unique}@company.local",
            'company_phone' => '08123456789',
            'address' => 'Jl. Alamat Baru No. 99 Jakarta', // diperbaiki
            'website' => 'https://resub.local',
            'pic_name' => 'PIC Baru',
            'pic_position' => 'Direktur',
            'pic_phone' => '08123456789',
            'revision_reply' => 'Alamat kantor sudah kami perbarui sesuai domisili terkini.',
        ]);

        $response->assertRedirect();
        $reg->refresh();

        $this->assertEquals('pending', $reg->status);
        $this->assertEquals('Jl. Alamat Baru No. 99 Jakarta', $reg->address);
    }

    public function test_11_approved_vendor_can_login_and_access_portal()
    {
        $unique = time();
        $vendor = Vendor::create([
            'code' => 'VND-LOGIN-' . $unique,
            'name' => 'PT Vendor Login ' . $unique,
            'is_active' => true,
        ]);

        $user = User::create([
            'name' => 'Vendor Approved',
            'email' => "appv{$unique}@vendor.local",
            'password' => Hash::make('password123'),
            'role' => 'vendor',
            'vendor_id' => $vendor->id,
            'is_active' => true,
        ]);

        VendorRegistration::create([
            'registration_number' => 'VREG-APPV-' . $unique,
            'company_name' => 'PT Vendor Login ' . $unique,
            'business_type' => 'PT',
            'npwp' => 'NPWP-APPV-' . $unique,
            'nib' => 'NIB-APPV-' . $unique,
            'company_email' => "appv{$unique}@vendor.local",
            'company_phone' => '08123456789',
            'address' => 'Jl. Sukses',
            'pic_name' => 'Vendor Approved',
            'pic_position' => 'Direktur',
            'pic_email' => "appv{$unique}@vendor.local",
            'pic_phone' => '08123456789',
            'pic_password' => Hash::make('password123'),
            'status' => 'approved',
            'approved_vendor_id' => $vendor->id,
            'approved_user_id' => $user->id,
        ]);

        $response = $this->post('/login', [
            'email' => "appv{$unique}@vendor.local",
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('vendor.dashboard'));
        $this->assertAuthenticatedAs($user);

        // Coba akses portal dashboard
        $portalResponse = $this->actingAs($user)->get(route('vendor.dashboard'));
        $portalResponse->assertStatus(200);
    }

    public function test_12_vendor_cannot_access_other_vendor_documents()
    {
        $unique1 = time();
        $unique2 = time() + 1;

        $v1 = Vendor::create(['code' => 'V1-' . $unique1, 'name' => 'V1', 'is_active' => true]);
        $u1 = User::create(['name' => 'U1', 'email' => "u1{$unique1}@v.local", 'password' => Hash::make('pass'), 'role' => 'vendor', 'vendor_id' => $v1->id, 'is_active' => true]);
        $r1 = VendorRegistration::create([
            'registration_number' => 'R1-' . $unique1, 'company_name' => 'V1', 'business_type' => 'PT',
            'npwp' => 'NPWP-1-' . $unique1, 'nib' => 'NIB-1-' . $unique1, 'company_email' => "u1{$unique1}@v.local",
            'company_phone' => '123', 'address' => 'A1', 'pic_name' => 'U1', 'pic_position' => 'D',
            'pic_email' => "u1{$unique1}@v.local", 'pic_phone' => '123', 'pic_password' => Hash::make('pass'),
            'status' => 'approved', 'approved_vendor_id' => $v1->id,
        ]);

        $v2 = Vendor::create(['code' => 'V2-' . $unique2, 'name' => 'V2', 'is_active' => true]);
        $u2 = User::create(['name' => 'U2', 'email' => "u2{$unique2}@v.local", 'password' => Hash::make('pass'), 'role' => 'vendor', 'vendor_id' => $v2->id, 'is_active' => true]);
        $r2 = VendorRegistration::create([
            'registration_number' => 'R2-' . $unique2, 'company_name' => 'V2', 'business_type' => 'PT',
            'npwp' => 'NPWP-2-' . $unique2, 'nib' => 'NIB-2-' . $unique2, 'company_email' => "u2{$unique2}@v.local",
            'company_phone' => '123', 'address' => 'A2', 'pic_name' => 'U2', 'pic_position' => 'D',
            'pic_email' => "u2{$unique2}@v.local", 'pic_phone' => '123', 'pic_password' => Hash::make('pass'),
            'status' => 'approved', 'approved_vendor_id' => $v2->id,
        ]);

        $doc2 = VendorRegistrationDocument::create([
            'vendor_registration_id' => $r2->id,
            'document_type' => 'nib',
            'file_name' => 'nib2.pdf',
            'file_path' => 'vendor_documents/' . $r2->id . '/nib.pdf',
            'file_size' => 1024,
            'mime_type' => 'application/pdf',
        ]);

        // User 1 mencoba download dokumen milik User 2
        $response = $this->actingAs($u1)->get(route('vendor-registration.document.download', $doc2->id));
        $response->assertStatus(403);
    }

    public function test_13_non_super_admin_cannot_approve_vendor()
    {
        $staff = User::create([
            'name' => 'Staff',
            'email' => 'staff@sipbarang.local',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'is_active' => true,
        ]);
        $unique = time();

        $reg = VendorRegistration::create([
            'registration_number' => 'VREG-FORBIDDEN-' . $unique,
            'company_name' => 'PT Forbidden ' . $unique,
            'business_type' => 'PT',
            'npwp' => 'NPWP-FORB-' . $unique,
            'nib' => 'NIB-FORB-' . $unique,
            'company_email' => "forb{$unique}@company.local",
            'company_phone' => '08123456789',
            'address' => 'Jl. Forbidden',
            'pic_name' => 'Budi',
            'pic_position' => 'Direktur',
            'pic_email' => "forb{$unique}@company.local",
            'pic_phone' => '08123456789',
            'pic_password' => Hash::make('password'),
            'status' => 'pending',
        ]);

        $response = $this->actingAs($staff)
            ->post(route('admin.vendor-management.approve', $reg->id));

        $response->assertStatus(403);
    }
}
