<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class B_LivingSituation extends Model
{
    use HasFactory;

    protected $fillable = [
        'status',
        'rent',
        'rooms_num',
        'house_situation'
    ];


    public function beneficiary(){
        return $this->belongsTo(Beneficiary::class);
    }
}
