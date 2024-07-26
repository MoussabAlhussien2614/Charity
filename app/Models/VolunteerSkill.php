<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VolunteerSkill extends Model
{
    use HasFactory;
    protected $fillable = [
        'v_id',
        'skill_id',
    ];

    public function Volunteer()
    {
        return $this->belongsTo(Volunteer::class);
    }

    public function VolunteerSkill()
    {
        return $this->belongsTo(VolunteerSkill::class);
    }
}
