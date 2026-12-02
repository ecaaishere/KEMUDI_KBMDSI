<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatRevisi extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'tanggal_revisi' => 'datetime',
            'tanggal_upload_ulang' => 'datetime',
        ];
    }

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(Pengajuan::class);
    }
}
