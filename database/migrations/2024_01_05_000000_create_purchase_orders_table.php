<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('po_number')->unique();
            $table->foreignId('purchase_request_id')->unique()->constrained('purchase_requests')->restrictOnDelete();
            $table->foreignId('vendor_id')->constrained('vendors')->restrictOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();

            $table->text('delivery_address')->nullable();
            $table->text('delivery_note')->nullable();
            $table->date('expected_date')->nullable();
            $table->decimal('total_amount', 15, 2)->default(0);

            $table->enum('status', [
                'dibuat',
                'menunggu_konfirmasi_vendor',
                'dikonfirmasi_vendor',
                'dalam_pengiriman',
                'menunggu_penerimaan',
                'diterima_sebagian',
                'perlu_retur',
                'selesai',
                'dibatalkan',
            ])->default('menunggu_konfirmasi_vendor');

            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('vendor_id');
        });

        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained('purchase_orders')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->decimal('price', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_order_items');
        Schema::dropIfExists('purchase_orders');
    }
};
