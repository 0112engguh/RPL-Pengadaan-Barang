<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_order_id',
        'item_id',
        'quantity',
        'price',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function goodsReceiptItems()
    {
        return $this->hasMany(GoodsReceiptItem::class);
    }

    public function receivedQuantity(): int
    {
        return (int) $this->goodsReceiptItems()->sum('quantity_received');
    }

    public function rejectedQuantity(): int
    {
        return (int) $this->goodsReceiptItems()->sum('quantity_rejected');
    }

    public function acceptedQuantity(): int
    {
        return max(0, $this->receivedQuantity() - $this->rejectedQuantity());
    }

    public function remainingQuantity(): int
    {
        // Barang yang ditolak tetap menunggu pengiriman ulang, jadi sisa dihitung dari yang diterima bersih.
        return max(0, $this->quantity - $this->acceptedQuantity());
    }
}
