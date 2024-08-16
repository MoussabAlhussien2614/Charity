<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class clothesWarehouse extends Model
{
    use HasFactory;

    protected $fillable = [
        'gender',
        'size',
        'season',
        'quantity'
    ];

    protected $table = 'clothesWarehouse';
}
