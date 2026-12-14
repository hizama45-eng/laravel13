@extends('layouts.app')

@section('title', 'Sirkulasi Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Daftar Peminjaman Buku</h3>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">+ Catat Peminjaman</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="5%">No</th>
                    <th>Peminjam (Anggota)</th>
                    <th>Buku yang Dipinjam</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th width="16%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($peminjamans as $pinjam)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="fw-semibold">{{ $pinjam->anggota->nama }}</div>
                            <small class="text-muted">{{ $pinjam->anggota->nim }}</small>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $pinjam->buku->judul }}</div>
                            <small class="text-muted">{{ $pinjam->buku->kode_buku }}</small>
                        </td>
                        <td>{{ $pinjam->tanggal_pinjam }}</td>
                        <td>{{ $pinjam->tanggal_kembali ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $pinjam->status === 'Dipinjam' ? 'text-bg-warning' : 'text-bg-success' }}">
                                {{ $pinjam->status }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('peminjaman.edit', $pinjam) }}" class="btn btn-sm btn-warning">Update</a>
                            <form action="{{ route('peminjaman.destroy', $pinjam) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus catatan peminjaman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada transaksi peminjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection