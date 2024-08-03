<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferBeneficiaryEconomicSituation extends Model
{
    use HasFactory;

    protected $fillable = [
        'beneficiary_id',
        'income',
        'income_source',
        'additional_details'
    ];

    protected $table = 'refer_beneficiary_economic_situations';

    public function beneficiary()
    {
        return $this->belongsTo(ReferBeneficiary::class, 'beneficiary_id'); // Foreign key
    }
}
