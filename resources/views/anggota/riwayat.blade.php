@extends('layouts.app')

@section('title', 'Riwayat Peminjaman Anggota')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">Riwayat Peminjaman: {{ $anggota->nama }}</h3>
        <small class="text-muted">
            NIM: {{ $anggota->nim }} |
            Kartu (1:1): {{ $anggota->kartuAnggota->nomor_kartu ?? 'Belum diterbitkan' }}
        </small>
    </div>
    <a href="{{ route('anggota.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">Daftar Buku yang Dipinjam (Relasi Many-to-Many)</div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="5%">No</th>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($anggota->bukus as $buku)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><code>{{ $buku->kode_buku }}</code></td>
                        <td class="fw-semibold">{{ $buku->judul }}</td>
                        <td>{{ $buku->pivot->tanggal_pinjam }}</td>
                        <td>{{ $buku->pivot->tanggal_kembali ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $buku->pivot->status === 'Dipinjam' ? 'text-bg-warning' : 'text-bg-success' }}">
                                {{ $buku->pivot->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Anggota ini belum pernah meminjam buku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection