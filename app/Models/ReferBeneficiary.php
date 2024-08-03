<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferBeneficiary extends Model
{
    use HasFactory;

    protected $fillable = [
        'offer_id',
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


    protected $table = 'refer_beneficiaries';


    public function family()
    {
        return $this->hasOne(ReferBeneficiaryFamily::class, 'beneficiary_id');
    }

    public function livingSituation()
    {
        return $this->hasOne(ReferBeneficiaryLivingSituation::class, 'beneficiary_id');
    }

    public function economicSituation()
    {
        return $this->hasOne(ReferBeneficiaryEconomicSituation::class, 'beneficiary_id');
    }

    public function offer()
    {
        return $this->belongsTo(ReferOffer::class);
    }

}
