<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class atcitem extends Model
{
    use HasFactory;
    protected $fillable = [
    'Name',
    'Price',
    'Quantity',
    'Image',
    'Total',
    'User_Id',
    'menu_item_id',
];

}
