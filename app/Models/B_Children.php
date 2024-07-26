<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class B_Children extends Model
{
    use HasFactory;

    protected $fillable = [
        'b_id',
        'name',
        'birth_date',
        'birth_place',
        'educational_status'
    ];

    public function family(){
        return $this->belongsTo(B_Family::class);
    }
}
