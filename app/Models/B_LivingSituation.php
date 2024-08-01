<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class B_LivingSituation extends Model
{
    use HasFactory;

    protected $table = 'b_living_situations';

    protected $fillable = [
        'beneficiary_id',
        'status',
        'rent',
        'rooms_num',
        'house_situation'
    ];

    public function beneficiary()
    {
        return $this->belongsTo(Beneficiary::class, 'beneficiary_id'); // Foreign key
    }
}
