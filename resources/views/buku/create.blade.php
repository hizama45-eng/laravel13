@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">Tambah Buku Baru</div>
    <div class="card-body">
        <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kode Buku</label>
                    <input type="text" name="kode_buku" value="{{ old('kode_buku') }}" placeholder="Contoh: BK-001"
                           class="form-control @error('kode_buku') is-invalid @enderror" required>
                    @error('kode_buku')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-8 mb-3">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" name="judul" value="{{ old('judul') }}"
                           class="form-control @error('judul') is-invalid @enderror" required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="penulis" value="{{ old('penulis') }}"
                           class="form-control @error('penulis') is-invalid @enderror" required>
                    @error('penulis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Stok Awal</label>
                    <input type="number" name="stok" value="{{ old('stok', 1) }}" min="0"
                           class="form-control @error('stok') is-invalid @enderror" required>
                    @error('stok')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Cover Buku (Opsional, maks. 2MB)</label>
                <input type="file" name="cover" accept="image/*"
                       class="form-control @error('cover') is-invalid @enderror">
                @error('cover')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection