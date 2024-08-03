<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferBeneficiarychildren extends Model
{
    use HasFactory;

    protected $fillable = [
        'b_family_id',
        'name',
        'c_birth_date',
        'c_birth_place',
        'educational_status'
    ];

    protected $table = 'refer_beneficiarychildrens';


    public function family()
    {
        return $this->belongsTo(ReferBeneficiaryFamily::class, 'b_family_id');
    }
}
