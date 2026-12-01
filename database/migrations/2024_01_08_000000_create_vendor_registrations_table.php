<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number')->unique();
            
            // Step 1: Data Perusahaan
            $table->string('company_name');
            $table->string('business_type'); // PT, CV, UD, Perorangan, Lainnya
            $table->string('npwp')->unique();
            $table->string('nib')->unique();
            $table->string('company_email');
            $table->string('company_phone');
            $table->text('address');
            $table->string('website')->nullable();

            // Step 2: Data PIC
            $table->string('pic_name');
            $table->string('pic_position');
            $table->string('pic_email')->unique();
            $table->string('pic_phone');
            $table->string('pic_password');

            // Status & Verification
            $table->enum('status', [
                'pending',
                'under_review',
                'revision_required',
                'approved',
                'rejected',
            ])->default('pending');

            $table->timestamp('email_verified_at')->nullable();
            $table->string('verification_token')->nullable()->unique();
            $table->text('revision_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();

            $table->foreignId('approved_vendor_id')->nullable()->constrained('vendors')->nullOnDelete();
            $table->foreignId('approved_user_id')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['status', 'created_at'], 'vreg_status_created_idx');
            $table->index('company_name', 'vreg_comp_name_idx');
        });

        Schema::create('vendor_registration_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_registration_id')->constrained('vendor_registrations')->cascadeOnDelete();
            $table->string('document_type'); // nib, npwp, company_profile, certificate
            $table->string('file_name');
            $table->string('file_path');
            $table->unsignedBigInteger('file_size');
            $table->string('mime_type');
            $table->timestamps();

            $table->index(['vendor_registration_id', 'document_type'], 'vreg_doc_reg_type_idx');
        });

        Schema::create('vendor_registration_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_registration_id')->constrained('vendor_registrations')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action'); // submitted, email_verified, under_review, revision_requested, revision_submitted, approved, rejected
            $table->string('status_before')->nullable();
            $table->string('status_after');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['vendor_registration_id', 'created_at'], 'vreg_hist_reg_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_registration_histories');
        Schema::dropIfExists('vendor_registration_documents');
        Schema::dropIfExists('vendor_registrations');
    }
};
