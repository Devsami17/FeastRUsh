<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class order_item extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'menu_item_id',
        'quantity',
        'price',
    ];

    public function order()
    {
        return $this->belongsTo(order::class);
    }
    public function menu_item()
    {
        return $this->belongsTo(menu_item::class,'menu_item_id'); 
    }

}
