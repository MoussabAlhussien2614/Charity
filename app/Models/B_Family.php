<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class B_Family extends Model
{
    use HasFactory;

    protected $table = 'b_families';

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

    public function beneficiary()
    {
        return $this->belongsTo(Beneficiary::class, 'beneficiary_id'); // Foreign key
    }

    public function children()
    {
        return $this->hasMany(B_Children::class, 'b_family_id'); // Foreign key
    }
}
