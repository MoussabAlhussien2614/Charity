<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class B_Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'b_id',
        'aid_suggested',
        'report_author',
        'team',
        'visit_starting_date',
        'visit_ending_date',
        'visit_period',
        'day',
        'date',
        'final_rate'
    ];

    protected $casts = [
        'team' => 'array',
        'aid_suggested' => 'array',
    ];

    protected $table = 'b_reports';

    public function beneficiary(){
        return $this->belongsTo(Beneficiary::class);
    }
}
