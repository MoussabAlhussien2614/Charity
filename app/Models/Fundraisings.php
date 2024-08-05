<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fundraisings extends Model
{
    use HasFactory;

    protected $table = 'fundraisings';

    protected $fillable = [
        'name',
        'caption',
        'photo',
        'start_date',
        'end_date',
        'goal',
        'remaining_amount',
        'current_percentage',
        'status',
    ];
    public function Fundraising_donations()
    {
        return $this->hasMany(Fundraising_donation::class ,'fundraising_id' );
    }
}
