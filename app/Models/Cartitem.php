<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    // ✅ Fillable columns (exactly matching your migration)
    protected $fillable = [
        'user_id',
        'item_id',
        'name',
        'price',
        'image',
        'quantity',
    ];

    // ✅ Relationship: CartItem belongs to a User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ✅ Relationship: CartItem belongs to an Item
  
    public function item() {
        return $this->belongsTo(Item::class, 'item_id');
    }


}
