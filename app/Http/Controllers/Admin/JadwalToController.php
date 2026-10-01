<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalTo;
use Illuminate\Http\Request;

class JadwalToController extends Controller
{
    /**
     * Tampilkan daftar master Jadwal TO
     */
    public function index()
    {
        $jadwals = JadwalTo::withCount('pesertas')->latest()->paginate(15);
        return view('admin.jadwal.index', compact('jadwals'));
    }

    /**
     * Form tambah Jadwal TO baru
     */
    public function create()
    {
        return view('admin.jadwal.create');
    }

    /**
     * Simpan Jadwal TO baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun'               => 'required|string|max:20',
            'batch'               => 'required|string|max:50',
            'nama_sesi'           => 'nullable|string|max:255',
            'tanggal_pelaksanaan' => 'nullable|date',
            'keterangan'          => 'nullable|string',
            'is_active'           => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        JadwalTo::create($validated);

        return redirect()->route('admin.jadwal.index')->with('success', 'Master Jadwal TO berhasil ditambahkan.');
    }

    /**
     * Form edit Jadwal TO
     */
    public function edit(JadwalTo $jadwal)
    {
        return view('admin.jadwal.edit', compact('jadwal'));
    }

    /**
     * Update Jadwal TO
     */
    public function update(Request $request, JadwalTo $jadwal)
    {
        $validated = $request->validate([
            'tahun'               => 'required|string|max:20',
            'batch'               => 'required|string|max:50',
            'nama_sesi'           => 'nullable|string|max:255',
            'tanggal_pelaksanaan' => 'nullable|date',
            'keterangan'          => 'nullable|string',
            'is_active'           => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $jadwal->update($validated);

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal TO berhasil diperbarui.');
    }

    /**
     * Hapus Jadwal TO
     */
    public function destroy(JadwalTo $jadwal)
    {
        if ($jadwal->pesertas()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus jadwal ini karena masih memiliki data peserta terdaftar.');
        }

        $jadwal->delete();
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal TO berhasil dihapus.');
    }
}
