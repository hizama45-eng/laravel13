<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['anggota', 'buku'])->latest()->get();

        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $anggotas = Anggota::orderBy('nama')->get();
        $bukus    = Buku::where('stok', '>', 0)->orderBy('judul')->get();

        return view('peminjaman.create', compact('anggotas', 'bukus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id'      => 'required|exists:anggota,id',
            'buku_id'         => 'required|exists:buku,id',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
        ]);

        $buku = Buku::findOrFail($validated['buku_id']);
        if ($buku->stok < 1) {
            return back()
                ->withInput()
                ->withErrors(['buku_id' => 'Stok buku sudah habis, tidak dapat dipinjam.']);
        }

        $validated['status'] = 'Dipinjam';

        Peminjaman::create($validated);
        $buku->decrement('stok');

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Transaksi peminjaman berhasil dicatat & stok buku berkurang 1.');
    }

    public function edit(Peminjaman $peminjaman)
    {
        $peminjaman->load(['anggota', 'buku']);

        return view('peminjaman.edit', compact('peminjaman'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'tanggal_kembali' => 'nullable|date|after_or_equal:' . $peminjaman->tanggal_pinjam,
            'status'          => 'required|in:Dipinjam,Dikembalikan',
        ]);

        // Sinkronisasi stok saat status berubah
        if ($peminjaman->status === 'Dipinjam' && $validated['status'] === 'Dikembalikan') {
            $peminjaman->buku->increment('stok');
        } elseif ($peminjaman->status === 'Dikembalikan' && $validated['status'] === 'Dipinjam') {
            if ($peminjaman->buku->stok < 1) {
                return back()->withErrors(['status' => 'Stok buku habis, tidak dapat mengubah status ke Dipinjam.']);
            }
            $peminjaman->buku->decrement('stok');
        }

        $peminjaman->update($validated);

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Status peminjaman berhasil diperbarui.');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'Dipinjam' && $peminjaman->buku) {
            $peminjaman->buku->increment('stok');
        }

        $peminjaman->delete();

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }
}
