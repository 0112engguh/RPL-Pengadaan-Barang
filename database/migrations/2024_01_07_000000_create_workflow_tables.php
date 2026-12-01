<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('approval_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_request_id')->constrained('purchase_requests')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('action', ['submit', 'approve', 'reject', 'revise']);
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['purchase_request_id', 'created_at']);
        });

        Schema::create('vendor_delivery_confirmations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained('purchase_orders')->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained('vendors')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['dikonfirmasi', 'dikirim', 'terlambat', 'diterima']);
            $table->date('estimated_delivery_date')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['purchase_order_id', 'created_at']);
        });

        Schema::create('returns', function (Blueprint $table) {
            $table->id();
            $table->string('return_number')->unique();
            $table->foreignId('purchase_order_id')->constrained('purchase_orders')->cascadeOnDelete();
            $table->foreignId('goods_receipt_id')->nullable()->constrained('goods_receipts')->nullOnDelete();
            $table->foreignId('requested_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('vendor_id')->constrained('vendors')->restrictOnDelete();
            $table->text('reason');
            $table->enum('status', ['diminta', 'dikonfirmasi', 'dikirim_ulang', 'selesai', 'ditolak'])->default('diminta');
            $table->text('resolution_note')->nullable();
            $table->date('expected_date')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('returns');
        Schema::dropIfExists('vendor_delivery_confirmations');
        Schema::dropIfExists('approval_histories');
    }
};
