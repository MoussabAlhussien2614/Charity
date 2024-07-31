<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class P_D_Category extends Model
{
    use HasFactory;
    protected $table = 'p_d_categories';
    protected $fillable = [
        'name',
    ];

    public function P_Donations()
    {
        return $this->hasMany(P_Donation::class);
    }
}
