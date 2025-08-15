<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    protected $fillable = [
        'id',
        'suppliers_id',
        'name',
        'images',
        'stock',
        'unit',
        'price',
        'disconut',
        'description',
    ];
}
