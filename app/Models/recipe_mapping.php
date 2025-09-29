<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class recipe_mapping extends Model
{
    use HasFactory;
    public function menu_item()
    {
        return $this->belongsTo(menu_item::class); //Here menu_item is my class name
    }
    public function ingredient()
    {
        return $this->belongsTo(ingredient::class);
    }
}
