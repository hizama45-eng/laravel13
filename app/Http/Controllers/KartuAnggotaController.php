<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\KartuAnggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KartuAnggotaController extends Controller
{
    public function index()
    {
        $kartus = KartuAnggota::with('anggota')->latest()->get();

        return view('kartu_anggota.index', compact('kartus'));
    }

    public function create()
    {
        // Hanya ambil anggota yang belum punya kartu (menjaga relasi 1-to-1)
        $anggotas = Anggota::doesntHave('kartuAnggota')->orderBy('nama')->get();

        return view('kartu_anggota.create', compact('anggotas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id'     => 'required|exists:anggota,id|unique:kartu_anggota,anggota_id',
            'nomor_kartu'    => 'required|string|max:50|unique:kartu_anggota,nomor_kartu',
            'berlaku_hingga' => 'required|date',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('kartu', 'public');
        }

        KartuAnggota::create($validated);

        return redirect()
            ->route('kartu-anggota.index')
            ->with('success', 'Kartu anggota berhasil diterbitkan.');
    }

    public function edit(KartuAnggota $kartuAnggota)
    {
        return view('kartu_anggota.edit', compact('kartuAnggota'));
    }

    public function update(Request $request, KartuAnggota $kartuAnggota)
    {
        $validated = $request->validate([
            'nomor_kartu'    => 'required|string|max:50|unique:kartu_anggota,nomor_kartu,' . $kartuAnggota->id,
            'berlaku_hingga' => 'required|date',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($kartuAnggota->foto) {
                Storage::disk('public')->delete($kartuAnggota->foto);
            }
            $validated['foto'] = $request->file('foto')->store('kartu', 'public');
        }

        $kartuAnggota->update($validated);

        return redirect()
            ->route('kartu-anggota.index')
            ->with('success', 'Kartu anggota berhasil diperbarui.');
    }

    public function destroy(KartuAnggota $kartuAnggota)
    {
        if ($kartuAnggota->foto) {
            Storage::disk('public')->delete($kartuAnggota->foto);
        }

        $kartuAnggota->delete();

        return redirect()
            ->route('kartu-anggota.index')
            ->with('success', 'Kartu anggota berhasil dihapus.');
    }
}