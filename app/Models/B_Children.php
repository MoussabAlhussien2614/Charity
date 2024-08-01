<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class B_Children extends Model
{
    use HasFactory;

    protected $table = 'b_children';

    protected $fillable = [
        'b_family_id',
        'name',
        'c_birth_date',
        'c_birth_place',
        'educational_status'
    ];

    public function family()
    {
        return $this->belongsTo(B_Family::class, 'b_family_id');
    }
}
