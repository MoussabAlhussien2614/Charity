<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferOffer extends Model
{
    use HasFactory;

    protected $fillable = [
        'r_first_name',
        'r_last_name',
        'r_phone',
        'r_additional_details',
        'r_email',
        'relation_with_beneficiary',
        'offer_status'
    ];

    protected $table = 'refer_offers';

    protected function beneficiary ()
    {
        $this ->hasOne(ReferBeneficiary::class,'offer_id');
    }
}
