<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VolunteerAvailable extends Model
{
    use HasFactory;
    protected $fillable = [
        'v_id',
        'day_id',
        'time_id',
    ];

}
