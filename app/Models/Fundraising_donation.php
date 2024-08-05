<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fundraising_donation extends Model
{
    use HasFactory;

    protected $table = 'fundraising_donations';

    protected $fillable = [
        'fundraising_id',
        'first_name',
        'last_name',
        'phone_num',
        'pay_date',
        'pay_method',
        'amount',
        'Electronic_payment',
        'region_id',
        'street',
        'details',
    ];
    public function program()
    {
        return $this->belongsTo(Fundraisings::class);
    }

}
