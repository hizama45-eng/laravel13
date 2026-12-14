@extends('layouts.app')

@section('title', 'Daftar Anggota')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Daftar Anggota</h3>
    <a href="{{ route('anggota.create') }}" class="btn btn-primary">+ Tambah Anggota</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="5%">No</th>
                    <th>NIM</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Kartu Anggota (1:1)</th>
                    <th width="12%">Pinjaman</th>
                    <th width="22%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($anggotas as $anggota)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><code>{{ $anggota->nim }}</code></td>
                        <td class="fw-semibold">{{ $anggota->nama }}</td>
                        <td>{{ $anggota->email }}</td>
                        <td>
                            @if ($anggota->kartuAnggota)
                                <span class="badge text-bg-success">{{ $anggota->kartuAnggota->nomor_kartu }}</span>
                            @else
                                <span class="badge text-bg-secondary">Belum Punya Kartu</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge text-bg-info">{{ $anggota->peminjamans_count }} Buku</span>
                        </td>
                        <td>
                            <a href="{{ route('anggota.riwayat', $anggota) }}" class="btn btn-sm btn-info text-white">Riwayat</a>
                            <a href="{{ route('anggota.edit', $anggota) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('anggota.destroy', $anggota) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus anggota ini beserta kartu dan riwayat pinjamannya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data anggota.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection