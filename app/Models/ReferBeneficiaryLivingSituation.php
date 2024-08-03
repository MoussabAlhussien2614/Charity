<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferBeneficiaryLivingSituation extends Model
{
    use HasFactory;

    protected $fillable = [
        'beneficiary_id',
        'status',
        'rent',
        'rooms_num',
        'house_situation'
    ];

    protected $table = 'refer_beneficiary_living_situations';


    public function beneficiary()
    {
        return $this->belongsTo(ReferBeneficiary::class, 'beneficiary_id'); // Foreign key
    }
}
