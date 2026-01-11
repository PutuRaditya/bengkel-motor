<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_phone',
        'customer_email',
        'license_plate',
        'brand',
        'model',
        'year',
        'engine_number',
        'chassis_number',
        'notes',
    ];

    public function serviceOrders()
    {
        return $this->hasMany(ServiceOrder::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
