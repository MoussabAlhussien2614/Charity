<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FoodWarehouse extends Model
{
    use HasFactory;

    protected $table = 'food_warehouse';

    protected $fillable = [
        'type',
        'quantity'
    ];
}
