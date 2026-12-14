@extends('layouts.app')

@section('title', 'Catat Peminjaman')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">Catat Transaksi Peminjaman Baru</div>
    <div class="card-body">
        <form action="{{ route('peminjaman.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Anggota Peminjam</label>
                <select name="anggota_id" class="form-select @error('anggota_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Anggota --</option>
                    @foreach ($anggotas as $anggota)
                        <option value="{{ $anggota->id }}" {{ old('anggota_id') == $anggota->id ? 'selected' : '' }}>
                            {{ $anggota->nim }} - {{ $anggota->nama }}
                        </option>
                    @endforeach
                </select>
                @error('anggota_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Buku (Hanya Stok Tersedia)</label>
                <select name="buku_id" class="form-select @error('buku_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Buku --</option>
                    @foreach ($bukus as $buku)
                        <option value="{{ $buku->id }}" {{ old('buku_id') == $buku->id ? 'selected' : '' }}>
                            [{{ $buku->kode_buku }}] {{ $buku->judul }} (Sisa Stok: {{ $buku->stok }})
                        </option>
                    @endforeach
                </select>
                @error('buku_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}"
                           class="form-control @error('tanggal_pinjam') is-invalid @enderror" required>
                    @error('tanggal_pinjam')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Rencana / Tanggal Kembali (Opsional)</label>
                    <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}"
                           class="form-control @error('tanggal_kembali') is-invalid @enderror">
                    @error('tanggal_kembali')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Peminjaman</button>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection