<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotifikasiProker extends Model
{
    protected $table = 'notifikasi_proker';

    protected $fillable = [
        'program_kerja_id',
        'pelaku_nama',
        'divisi',
        'progres_sebelum',
        'progres_sesudah',
        'pesan',
        'dibaca',
    ];

    protected $casts = [
        'progres_sebelum' => 'integer',
        'progres_sesudah' => 'integer',
        'dibaca' => 'boolean',
    ];

    public function programKerja(): BelongsTo
    {
        return $this->belongsTo(
            ProgramKerja::class,
            'program_kerja_id'
        );
    }
}