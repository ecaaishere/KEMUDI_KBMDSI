<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KasTransaction extends Model
{
    protected $fillable = ['date', 'description', 'related_party', 'type', 'amount'];

    protected function casts(): array
    {
        return ['date' => 'date', 'amount' => 'integer'];
    }
}
