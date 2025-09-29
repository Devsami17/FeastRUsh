<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class favourite extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'menu_item_id'];

    public function user() {
        return $this->belongsTo(user::class);
    }

    public function menuItem() {
        return $this->belongsTo(menu_item::class);
    }
}
