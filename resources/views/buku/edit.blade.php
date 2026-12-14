@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">Edit Data Buku</div>
    <div class="card-body">
        <form action="{{ route('buku.update', $buku) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kode Buku</label>
                    <input type="text" name="kode_buku" value="{{ old('kode_buku', $buku->kode_buku) }}"
                           class="form-control @error('kode_buku') is-invalid @enderror" required>
                    @error('kode_buku')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-8 mb-3">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" name="judul" value="{{ old('judul', $buku->judul) }}"
                           class="form-control @error('judul') is-invalid @enderror" required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="penulis" value="{{ old('penulis', $buku->penulis) }}"
                           class="form-control @error('penulis') is-invalid @enderror" required>
                    @error('penulis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" value="{{ old('stok', $buku->stok) }}" min="0"
                           class="form-control @error('stok') is-invalid @enderror" required>
                    @error('stok')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Ganti Cover (Kosongkan jika tidak ingin mengubah)</label>
                @if ($buku->cover)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $buku->cover) }}" alt="{{ $buku->judul }}"
                             width="80" height="105" class="rounded object-fit-cover border">
                    </div>
                @endif
                <input type="file" name="cover" accept="image/*"
                       class="form-control @error('cover') is-invalid @enderror">
                @error('cover')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection