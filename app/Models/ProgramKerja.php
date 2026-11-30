<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramKerja extends Model
{
    protected $table = 'program_kerja';

    protected $fillable = [
        'kode', 'nama', 'divisi', 'pic', 'tanggal_mulai', 'tanggal_selesai',
        'tempat', 'pagu', 'progres', 'tahap', 'status_lpj',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'pagu' => 'decimal:2',
        'progres' => 'integer',
    ];
}
