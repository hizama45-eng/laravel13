@extends('layouts.app')

@section('title', 'Edit Kartu Anggota')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">Edit Kartu Anggota: {{ $kartuAnggota->anggota->nama }}</div>
    <div class="card-body">
        <form action="{{ route('kartu-anggota.update', $kartuAnggota) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor Kartu</label>
                    <input type="text" name="nomor_kartu" value="{{ old('nomor_kartu', $kartuAnggota->nomor_kartu) }}"
                           class="form-control @error('nomor_kartu') is-invalid @enderror" required>
                    @error('nomor_kartu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Berlaku Hingga</label>
                    <input type="date" name="berlaku_hingga" value="{{ old('berlaku_hingga', $kartuAnggota->berlaku_hingga) }}"
                           class="form-control @error('berlaku_hingga') is-invalid @enderror" required>
                    @error('berlaku_hingga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Ganti Foto (Kosongkan jika tidak ingin mengubah)</label>
                @if ($kartuAnggota->foto)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $kartuAnggota->foto) }}" alt="Foto"
                             width="90" height="90" class="rounded object-fit-cover border">
                    </div>
                @endif
                <input type="file" name="foto" accept="image/*"
                       class="form-control @error('foto') is-invalid @enderror">
                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('kartu-anggota.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection