<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Volunteer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'father_name',
        'mother_name',
        'address_id',
        'phone_num',
        'WhatsAPP_num',
        'nationality',
        'birth_date',
        'has_physical_problems',
        'volunteering_reasons',
        'current_other_charities',
        'courses_taken',
        'skills',
        'potential_gains',
        'active'
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function skills()
    {
        return $this->hasMany(VolunteerSkill::class,'v_id');
    }

    public function pre_Experiences()
    {
        return $this->hasMany(VolunteerPreExperience::class);
    }


    public function educationalLevels()
    {
        return $this->hasMany(EducationalLevel::class, 'v_id');
    }


    public function days()
    {
        return $this->BelongsToMany(Day::class,'volunteer_availables');
    }

    public function times()
    {
        return $this->BelongsToMany(Time::class,'volunteer_availables');
    }

    public function campaings()
    {
        return $this->belongsToMany(VolunteerCampaings::class,'participations');
    }
    public function participations()
    {
        return $this->hasMany(Participation::class, 'v_id');
    }
}
