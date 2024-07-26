<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class P2P_campaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'p2p_user_id',
        'campaign_name',
        'start_date',
        'end_date'
    ];


    public function p2p_user()
    {
        return $this->belongsTo(P2P_user::class);
    }

    public function p2p_report(){
        return $this->hasMany(P2P_report::class);
    }



}
