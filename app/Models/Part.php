<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Part extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'name',
        'description',
        'price',
        'quantity',
        'supplier',
        'reorder_level',
    ];

    public function serviceItems()
    {
        return $this->hasMany(ServiceItem::class);
    }
}
