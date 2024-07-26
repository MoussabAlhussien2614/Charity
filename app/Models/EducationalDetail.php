<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EducationalDetail extends Model
{
    use HasFactory;
    protected $fillable = [
        'educational_level_id',
        'school',
        'from',
        'to',
        'certificate',
        'specialization',
        'graduation_rate',
    ];

    public function educationalLevel()
    {
        return $this->belongsTo(EducationalLevel::class, 'educational_level_id');
    }
}
