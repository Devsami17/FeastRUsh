<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\favourite;

class menu_item extends Model
{
    use HasFactory;

    public function category()
{
    return $this->belongsTo(Category::class);
}
public function favouriteBy() {
    return $this->hasMany(favourite::class);
}


}

