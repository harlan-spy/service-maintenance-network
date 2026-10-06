<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'alamat',
        'perangkat',
        'prioritas',
        'status',
    ];

    /**
     * Relasi ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke data perbaikan
     */
    public function perbaikans()
    {
        return $this->hasMany(Perbaikan::class);
    }
}