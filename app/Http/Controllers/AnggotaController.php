<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggotas = Anggota::with('kartuAnggota')
            ->withCount('peminjamans')
            ->latest()
            ->get();

        return view('anggota.index', compact('anggotas'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|string|max:20|unique:anggota,nim',
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:anggota,email',
        ]);

        Anggota::create($validated);

        return redirect()
            ->route('anggota.index')
            ->with('success', 'Data anggota berhasil ditambahkan.');
    }

    public function edit(Anggota $anggota)
    {
        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota)
    {
        $validated = $request->validate([
            'nim' => 'required|string|max:20|unique:anggota,nim,'.$anggota->id,
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:anggota,email,'.$anggota->id,
        ]);

        $anggota->update($validated);

        return redirect()
            ->route('anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggota)
    {
        // Hapus file foto kartu anggota jika ada
        if ($anggota->kartuAnggota && $anggota->kartuAnggota->foto) {
            Storage::disk('public')->delete($anggota->kartuAnggota->foto);
        }

        // Kembalikan stok buku yang statusnya masih Dipinjam
        foreach ($anggota->peminjamans as $pinjam) {
            if ($pinjam->status === 'Dipinjam' && $pinjam->buku) {
                $pinjam->buku->increment('stok');
            }
        }

        $anggota->delete();

        return redirect()
            ->route('anggota.index')
            ->with('success', 'Data anggota berhasil dihapus.');
    }

    // Menampilkan daftar buku yang dipinjam anggota via relasi Many-to-Many
    public function riwayat(Anggota $anggota)
    {
        $anggota->load(['kartuAnggota', 'bukus']);

        return view('anggota.riwayat', compact('anggota'));
    }
}
