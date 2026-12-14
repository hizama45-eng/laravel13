@extends('layouts.app')

@section('title', 'Terbitkan Kartu Anggota')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">Terbitkan Kartu Anggota Baru</div>
    <div class="card-body">
        <form action="{{ route('kartu-anggota.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Pilih Anggota (Yang Belum Memiliki Kartu)</label>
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

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor Kartu</label>
                    <input type="text" name="nomor_kartu" value="{{ old('nomor_kartu') }}" placeholder="Contoh: KRT-2026-001"
                           class="form-control @error('nomor_kartu') is-invalid @enderror" required>
                    @error('nomor_kartu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Berlaku Hingga</label>
                    <input type="date" name="berlaku_hingga" value="{{ old('berlaku_hingga') }}"
                           class="form-control @error('berlaku_hingga') is-invalid @enderror" required>
                    @error('berlaku_hingga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Foto Pemilik Kartu (Opsional, maks. 2MB)</label>
                <input type="file" name="foto" accept="image/*"
                       class="form-control @error('foto') is-invalid @enderror">
                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Terbitkan Kartu</button>
                <a href="{{ route('kartu-anggota.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection