<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class P2P_report extends Model
{
    use HasFactory;

    protected $fillable = [
        'c_id',
        'title',
        'body',
        'date'
    ];


    public function p2p_campaign(){
        return $this->belongsTo(P2P_campaign::class);
    }
}
