<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beneficiary extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'father_name',
        'mother_name',
        'living_status',
        'birth_date',
        'birth_place',
        'marital_status',
        'educational_level',
        'profession',
        'previous_address',
        'current_address',
        'mobile_number',
        'telephone_number',

    ];

    public function family()
    {
        return $this->hasOne(B_Family::class, 'beneficiary_id');
    }

    public function livingSituation()
    {
        return $this->hasOne(B_LivingSituation::class, 'beneficiary_id');
    }

    public function economicSituation()
    {
        return $this->hasOne(B_EconomicSituation::class, 'beneficiary_id');
    }

    public function report()
    {
        return $this->hasOne(B_Report::class,'b_id');
    }

}
