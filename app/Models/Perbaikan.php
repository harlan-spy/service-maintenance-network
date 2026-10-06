<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perbaikan extends Model
{
    protected $fillable = [
        'laporan_id',
        'teknisi_id',
        'perintah_admin',
        'status',
        'catatan_teknisi',
        'tanggal_mulai',
        'tanggal_selesai',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'datetime',
            'tanggal_selesai' => 'datetime',
        ];
    }

    public function laporan()
    {
        return $this->belongsTo(Laporan::class);
    }

    public function teknisi()
    {
        return $this->belongsTo(Teknisi::class);
    }
}