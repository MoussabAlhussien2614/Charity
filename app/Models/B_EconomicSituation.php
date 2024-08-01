<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class B_EconomicSituation extends Model
{
    use HasFactory;

    protected $table = 'b_economic_situations';

    protected $fillable = [
        'beneficiary_id',
        'income',
        'income_source',
        'additional_details'
    ];



    public function beneficiary()
    {
        return $this->belongsTo(Beneficiary::class, 'beneficiary_id'); // Foreign key
    }

}
