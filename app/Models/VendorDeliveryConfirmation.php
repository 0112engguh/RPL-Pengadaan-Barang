<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorDeliveryConfirmation extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_order_id',
        'vendor_id',
        'user_id',
        'status',
        'estimated_delivery_date',
        'note',
    ];

    protected function casts(): array
    {
        return ['estimated_delivery_date' => 'date'];
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
