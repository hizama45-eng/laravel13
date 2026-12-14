@extends('layouts.app')

@section('title', 'Daftar Kartu Anggota')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Daftar Kartu Anggota (Relasi 1-to-1)</h3>
    <a href="{{ route('kartu-anggota.create') }}" class="btn btn-primary">+ Terbitkan Kartu</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="5%">No</th>
                    <th width="10%">Foto</th>
                    <th>Nomor Kartu</th>
                    <th>Pemilik (Anggota)</th>
                    <th>Berlaku Hingga</th>
                    <th width="16%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kartus as $kartu)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="text-center">
                            @if ($kartu->foto)
                                <img src="{{ asset('storage/' . $kartu->foto) }}" alt="Foto"
                                     width="56" height="56" class="rounded object-fit-cover border">
                            @else
                                <span class="text-muted small">Tanpa foto</span>
                            @endif
                        </td>
                        <td class="fw-semibold"><code>{{ $kartu->nomor_kartu }}</code></td>
                        <td>{{ $kartu->anggota->nama }} ({{ $kartu->anggota->nim }})</td>
                        <td>{{ $kartu->berlaku_hingga }}</td>
                        <td>
                            <a href="{{ route('kartu-anggota.edit', $kartu) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('kartu-anggota.destroy', $kartu) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus kartu anggota ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada kartu anggota yang diterbitkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection