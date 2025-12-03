<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengaduan extends Model
{
    protected $fillable = [
        'id_users',
        'nama',
        'nik',
        'tgl_pengaduan',
        'isi_laporan',
        'foto',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_users');
    }

    public function tanggapans(): HasMany
    {
        return $this->hasMany(Tanggapan::class, 'id_pengaduan');
    }
}
