<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'address',
        'v_id'
    ];

    public function Volunteer()
    {
        return $this->hasMany(Volunteer::class);
    }
}
