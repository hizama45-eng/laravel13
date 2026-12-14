<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('buku')]
#[Fillable(['kode_buku', 'judul', 'penulis', 'stok', 'cover'])]
class Buku extends Model
{
    // Relasi 3: One-to-Many (1 Buku memiliki banyak riwayat Peminjaman)
    public function peminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'buku_id');
    }

    // Invers Relasi 4: Many-to-Many (Buku dipinjam oleh banyak Anggota)
    public function anggotas(): BelongsToMany
    {
        return $this->belongsToMany(Anggota::class, 'peminjaman', 'buku_id', 'anggota_id')
            ->withPivot(['id', 'tanggal_pinjam', 'tanggal_kembali', 'status'])
            ->withTimestamps();
    }
}
