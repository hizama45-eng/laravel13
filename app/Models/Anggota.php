<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Table('anggota')]
#[Fillable(['nim', 'nama', 'email'])]
class Anggota extends Model
{
    // Relasi 1: One-to-One (1 Anggota memiliki 1 Kartu Anggota)
    public function kartuAnggota(): HasOne
    {
        return $this->hasOne(KartuAnggota::class, 'anggota_id');
    }

    // Relasi 2: One-to-Many (1 Anggota memiliki banyak Peminjaman)
    public function peminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'anggota_id');
    }

    // Relasi 4: Many-to-Many (Anggota meminjam banyak Buku lewat tabel peminjaman)
    public function bukus(): BelongsToMany
    {
        return $this->belongsToMany(Buku::class, 'peminjaman', 'anggota_id', 'buku_id')
            ->withPivot(['id', 'tanggal_pinjam', 'tanggal_kembali', 'status'])
            ->withTimestamps();
    }
}