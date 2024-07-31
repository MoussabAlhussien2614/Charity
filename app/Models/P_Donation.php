<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class P_Donation extends Model
{
    use HasFactory;

    protected $table = 'p_donations';

    protected $fillable = [
        'category_id',
        'item',
        'item_description',
        'first_name',
        'last_name',
        'address',
        'date',
        'phone_num',
        'status',
    ];
    public function category()
    {
        return $this->belongsTo(P_D_Category::class);
    }
}
