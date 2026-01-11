<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_order_id',
        'part_id',
        'description',
        'quantity',
        'unit_price',
        'subtotal',
    ];

    public function serviceOrder()
    {
        return $this->belongsTo(ServiceOrder::class);
    }

    public function part()
    {
        return $this->belongsTo(Part::class);
    }
}
