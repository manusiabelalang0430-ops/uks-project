<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KunjunganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kunjungans = Kunjungan::with(['siswa', 'obat'])
            ->when(request('search'), function ($q, $search) {
                $q->where('keluhan', 'like', "%{$search}%")
                  ->orWhereHas('siswa', fn ($s) => $s->where('nama', 'like', "%{$search}%"))
                  ->orWhereHas('obat', fn ($o) => $o->where('nama_obat', 'like', "%{$search}%"));
            })
            ->when(request('tanggal'), fn ($q, $tanggal) =>
                $q->whereDate('tanggal_kunjungan', $tanggal))
            ->latest('tanggal_kunjungan')
            ->paginate(10)
            ->withQueryString();

        return view('kunjungan.index', compact('kunjungans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswas = \App\Models\Siswa::orderBy('nama')->get();
        $obats = Obat::where('jumlah_stok', '>', 0)->orderBy('nama_obat')->get();
        return view('kunjungan.create', compact('siswas', 'obats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => ['required', 'exists:siswa,id'],
            'obat_id' => ['required', 'exists:obat,id'],
            'keluhan' => ['required', 'string'],
            'tanggal_kunjungan' => ['required', 'date'],
            'jumlah_obat' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($validated) {
            $obat = Obat::lockForUpdate()->findOrFail($validated['obat_id']);
            if ($obat->jumlah_stok < $validated['jumlah_obat']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'jumlah_obat' => 'Jumlah obat melebihi stok yang tersedia.',
                ]);
            }
            Kunjungan::create($validated);
            $obat->decrement('jumlah_stok', $validated['jumlah_obat']);
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kunjungan $kunjungan)
    {
        $kunjungan->load(['siswa', 'obat']);
        return view('kunjungan.show', compact('kunjungan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kunjungan $kunjungan)
    {
        $kunjungan->load(['siswa', 'obat']);
        $siswas = \App\Models\Siswa::orderBy('nama')->get();
        $obats = Obat::orderBy('nama_obat')->get();
        return view('kunjungan.edit', compact('kunjungan', 'siswas', 'obats'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kunjungan $kunjungan)
    {
        $validated = $request->validate([
            'siswa_id' => ['required', 'exists:siswa,id'],
            'obat_id' => ['required', 'exists:obat,id'],
            'keluhan' => ['required', 'string'],
            'tanggal_kunjungan' => ['required', 'date'],
            'jumlah_obat' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($kunjungan, $validated) {
            $oldObat = Obat::lockForUpdate()->findOrFail($kunjungan->obat_id);
            $oldObat->increment('jumlah_stok', $kunjungan->jumlah_obat);

            $newObat = Obat::lockForUpdate()->findOrFail($validated['obat_id']);
            if ($newObat->jumlah_stok < $validated['jumlah_obat']) {
                $oldObat->decrement('jumlah_stok', $kunjungan->jumlah_obat);
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'jumlah_obat' => 'Jumlah obat melebihi stok yang tersedia.',
                ]);
            }

            $newObat->decrement('jumlah_stok', $validated['jumlah_obat']);
            $kunjungan->update($validated);
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kunjungan $kunjungan)
    {
        DB::transaction(function () use ($kunjungan) {
            $obat = Obat::lockForUpdate()->findOrFail($kunjungan->obat_id);
            $obat->increment('jumlah_stok', $kunjungan->jumlah_obat);
            $kunjungan->delete();
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil dihapus.');
    }
}
