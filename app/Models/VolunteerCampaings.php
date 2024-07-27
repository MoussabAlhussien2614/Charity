<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VolunteerCampaings extends Model
{
    use HasFactory;

    protected $fillable = [
        'photo',
        'name',
        'start_date',
        'volunteer_needed',
        'volunteer_number',
        'caption',
        'status'
    ];


    public function volunteer()
    {
        return $this->belongsToMany(Volunteer::class,'participations');
    }
    public function participations()
    {
        return $this->hasMany(Participation::class, 'campaing_id');
    }


}
