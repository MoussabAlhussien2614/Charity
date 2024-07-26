<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VolunteerPreExperience extends Model
{
    use HasFactory;
    protected $fillable = [
        'v_id',
        'organization',
        'period',
        'role',
    ];
    
    public function Volunteer()
    {
        return $this->belongsTo(Volunteer::class);
    }
}
