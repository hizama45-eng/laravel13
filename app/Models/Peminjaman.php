<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('peminjaman')]
#[Fillable(['anggota_id', 'buku_id', 'tanggal_pinjam', 'tanggal_kembali', 'status'])]
class Peminjaman extends Model
{
    // Invers Relasi 2: Peminjaman dimiliki oleh 1 Anggota
    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }

    // Invers Relasi 3: Peminjaman merujuk pada 1 Buku
    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }
}