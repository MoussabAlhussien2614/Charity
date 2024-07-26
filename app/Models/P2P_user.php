<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class P2P_user extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'user_name'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function p2p_campaign(){
        return $this->hasMany(P2P_campaign::class);
    }

}
