<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participation extends Model
{
    use HasFactory;
    protected $fillable = [
        'v_id',
        'campaing_id',
    ];

    public function volunteer()
    {
        return $this->belongsTo(Volunteer::class, 'v_id');
    }

    public function campaing()
    {
        return $this->belongsTo(VolunteerCampaings::class, 'campaing_id');
    }


}
