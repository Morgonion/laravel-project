<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
        protected $fillable = [
        'user_id',
        'name',
        'address',
        'phone',
        'total_price',
    ];
      public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
