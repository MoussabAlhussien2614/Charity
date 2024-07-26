<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EducationalLevel extends Model
{
    use HasFactory;

    protected $fillable = [
        'v_id',
        'level_name',
    ];

    public function volunteer()
    {
        return $this->belongsTo(Volunteer::class, 'v_id');
    }

    public function educationalDetails()
    {
        return $this->hasMany(EducationalDetail::class, 'educational_level_id');
    }
}
