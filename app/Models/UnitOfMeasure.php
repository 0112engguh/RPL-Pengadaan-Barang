<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitOfMeasure extends Model
{
    use HasFactory;

    protected $table = 'units_of_measure';

    protected $fillable = ['code', 'name', 'symbol'];

    public function items()
    {
        return $this->hasMany(Item::class, 'unit_of_measure_id');
    }
}
