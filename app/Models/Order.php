<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // Aktifkan timestamps karena sudah ada di database kamu
    public $timestamps = true;

    protected $fillable = [
        'user_id', 
        'total_harga', 
        'catatan', 
        'bukti_transfer', 
        'status'
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }
}