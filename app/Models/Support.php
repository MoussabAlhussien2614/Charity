<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Support extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'first_name',
        'last_name',
        'phone_num',
        'item',
        'item_details',
        'address',
        'start_date',
        'end_date',
        'status',
    ];
    public function category()
    {
        return $this->belongsTo(Support_category::class, 'category_id');
    }
}
