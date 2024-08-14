<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Support_category extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'photo',
    ];
    public function supports()
    {
        return $this->hasMany(Support::class, 'category_id');
    }
}
