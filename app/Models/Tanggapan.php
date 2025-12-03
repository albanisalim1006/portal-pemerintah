<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tanggapan extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'id_pengaduan',
        'id_petugas',
        'tanggapan',
        'tgl_tanggapan',
    ];

    protected $dates = ['deleted_at'];

    public function pengaduan(): BelongsTo
    {
        return $this->belongsTo(Pengaduan::class, 'id_pengaduan');
    }


    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_petugas');
    }
}
