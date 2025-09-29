<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\review;

class order extends Model
{
    use HasFactory;
    protected $fillable = [
    'customer_id',
    'user_id',
    'table_id',
    'order_type',
    'status',
    'total_amount',
    'paid_amount',
    'change_amount',
    'payment_method',
    'order_time',
    'delivery_time',
];
        public function customer()
    {
        return $this->belongsTo(customer::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class); 
    }
    public function table()
    {
        return $this->belongsTo(table::class); 
    }
    public function order_items() 
    { 
        return $this->hasMany(order_item::class);
    }
    public function review() {
    return $this->hasOne(review::class);
}
}
