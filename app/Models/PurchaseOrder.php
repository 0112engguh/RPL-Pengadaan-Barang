<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'po_number',
        'purchase_request_id',
        'vendor_id',
        'created_by',
        'delivery_address',
        'delivery_note',
        'expected_date',
        'total_amount',
        'status',
        'confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'expected_date' => 'date',
            'total_amount' => 'decimal:2',
            'confirmed_at' => 'datetime',
        ];
    }

    public function purchaseRequest()
    {
        return $this->belongsTo(PurchaseRequest::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    public function goodsReceipts()
    {
        return $this->hasMany(GoodsReceipt::class);
    }

    public function deliveryConfirmations()
    {
        return $this->hasMany(VendorDeliveryConfirmation::class);
    }

    public function returns()
    {
        return $this->hasMany(ReturnRecord::class);
    }

    public function recalculateTotal(): void
    {
        $this->total_amount = $this->items()->sum('subtotal');
        $this->save();
    }

    public function isOpen(): bool
    {
        return ! in_array($this->status, ['selesai', 'dibatalkan'], true);
    }

    /**
     * Sinkronkan status PO dan PR berdasarkan seluruh penerimaan barang.
     */
    public function syncReceiptStatus(): void
    {
        $items = $this->items()
            ->withSum('goodsReceiptItems as received_total', 'quantity_received')
            ->withSum('goodsReceiptItems as rejected_total', 'quantity_rejected')
            ->get();

        $openReturns = $this->returns()->whereNotIn('status', ['ditolak', 'selesai'])->exists();
        $anyReceived = $items->contains(fn ($item) => ($item->received_total - $item->rejected_total) > 0);
        $allComplete = $items->every(fn ($item) => ($item->received_total - $item->rejected_total) >= $item->quantity);
        $hasPendingReplacement = $items->contains(
            fn ($item) => $item->rejected_total > 0 && ($item->received_total - $item->rejected_total) < $item->quantity
        );

        // Barang ditolak tetap perlu retur sampai penggantinya diterima dan retur ditutup.
        $status = match (true) {
            $openReturns || $hasPendingReplacement => 'perlu_retur',
            $allComplete && $anyReceived => 'selesai',
            $anyReceived => 'diterima_sebagian',
            default => 'menunggu_penerimaan',
        };

        $this->update(['status' => $status]);

        $prStatus = match ($status) {
            'selesai' => 'selesai',
            'perlu_retur' => 'perlu_retur',
            'diterima_sebagian' => 'diterima_sebagian',
            default => 'menunggu_penerimaan',
        };

        $this->purchaseRequest?->update(['status' => $prStatus]);
    }
}
