<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program_donation extends Model
{
    use HasFactory;

    protected $table = 'program_donations';

    protected $fillable = [
        'program_id',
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
        return $this->belongsTo(Programs::class);
    }

}
