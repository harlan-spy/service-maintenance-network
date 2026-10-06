<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Teknisi extends Model
{
    protected $fillable = [
        'user_id',
        'nama',
        'no_hp',
        'spesialisasi',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function perbaikans()
    {
        return $this->hasMany(Perbaikan::class);
    }
}