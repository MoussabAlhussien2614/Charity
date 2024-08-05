<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Programs extends Model
{
    use HasFactory;
    protected $table = 'programs';

    protected $fillable = [
        'name',
        'caption',
        'photo',
        'current_amount',
        'status',
    ];
    // public function Program_donations()
    // {
    //     return $this->hasMany(Program_donation::class);
    // }

    public function Program_donations()
    {
        return $this->hasMany(Program_donation::class, 'program_id');
    }
}
