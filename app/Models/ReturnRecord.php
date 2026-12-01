<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnRecord extends Model
{
    use HasFactory;

    protected $table = 'returns';

    protected $fillable = [
        'return_number',
        'purchase_order_id',
        'goods_receipt_id',
        'requested_by',
        'vendor_id',
        'reason',
        'status',
        'resolution_note',
        'expected_date',
    ];

    protected function casts(): array
    {
        return ['expected_date' => 'date'];
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function goodsReceipt()
    {
        return $this->belongsTo(GoodsReceipt::class);
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
