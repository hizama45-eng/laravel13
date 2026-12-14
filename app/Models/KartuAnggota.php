<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('kartu_anggota')]
#[Fillable(['anggota_id', 'nomor_kartu', 'berlaku_hingga', 'foto'])]
class KartuAnggota extends Model
{
    // Invers Relasi 1: One-to-One (Kartu dimiliki oleh 1 Anggota)
    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }
}