<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'purchase_rate', 'sale_rate',
        'tax', 'net_rate', 'category', 'quantity', 'unit',
        'barcode', 'pct_code', 'image'
    ];
}
