<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferBeneficiaryFamily extends Model
{
    use HasFactory;

    protected $fillable = [
        'beneficiary_id',
        'partner_name',
        'partner_father_name',
        'partner_mother_name',
        'partner_birth_date',
        'partner_birth_place',
        'family_members_number',
        'males_number',
        'female_number',
        'family_provider_name',
        'family_provider_identity',
        'people_count_on_fp',
        'under18',
        'above18',
        'above60',
        'special_needs',
        'special_needs_situation',
        'relatives_at_home'
    ];

    protected $table = 'refer_beneficiary_families';


    public function beneficiary()
    {
        return $this->belongsTo(ReferBeneficiary::class, 'beneficiary_id'); // Foreign key
    }
}
