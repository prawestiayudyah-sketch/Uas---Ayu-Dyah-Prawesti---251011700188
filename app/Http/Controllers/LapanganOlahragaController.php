<?php

namespace App\Http\Controllers;

use App\Models\LapanganOlahraga;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class LapanganOlahragaController extends Controller
{
    // =====================================
    // MENAMPILKAN DATA LAPANGAN DI ADMIN
    // =====================================

    public function index()
    {
        $lapangans = LapanganOlahraga::latest()->get();

        return view('admin.lapangan.index', compact('lapangans'));
    }


    // =====================================
    // FORM TAMBAH DATA LAPANGAN
    // =====================================

    public function create()
    {
        return view('admin.lapangan.create');
    }


    // =====================================
    // MENYIMPAN DATA LAPANGAN BARU
    // =====================================

    public function store(Request $request)
    {
        $request->validate([
            'nama_lapangan' => 'required|string|max:255',
            'jenis'         => 'required|string|max:100',
            'lokasi'        => 'required|string|max:255',
            'kondisi'       => 'required|string|max:100',
            'gambar'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only([
            'nama_lapangan',
            'jenis',
            'lokasi',
            'kondisi'
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')
                ->store('lapangan', 'public');
        }

        LapanganOlahraga::create($data);

        return redirect()->route('lapangan.index')
            ->with('success', 'Data lapangan berhasil ditambahkan!');
    }


    // =====================================
    // FORM EDIT DATA LAPANGAN
    // =====================================

    public function edit(LapanganOlahraga $lapangan)
    {
        return view('admin.lapangan.edit', compact('lapangan'));
    }


    // =====================================
    // MEMPERBARUI DATA LAPANGAN
    // =====================================

    public function update(Request $request, LapanganOlahraga $lapangan)
    {
        $request->validate([
            'nama_lapangan' => 'required|string|max:255',
            'jenis'         => 'required|string|max:100',
            'lokasi'        => 'required|string|max:255',
            'kondisi'       => 'required|string|max:100',
            'gambar'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only([
            'nama_lapangan',
            'jenis',
            'lokasi',
            'kondisi'
        ]);

        if ($request->hasFile('gambar')) {

            if ($lapangan->gambar) {
                Storage::disk('public')->delete($lapangan->gambar);
            }

            $data['gambar'] = $request->file('gambar')
                ->store('lapangan', 'public');
        }

        $lapangan->update($data);

        return redirect()->route('lapangan.index')
            ->with('success', 'Data lapangan berhasil diupdate!');
    }


    // =====================================
    // MENGHAPUS DATA LAPANGAN
    // =====================================

    public function destroy(LapanganOlahraga $lapangan)
    {
        if ($lapangan->gambar) {
            Storage::disk('public')->delete($lapangan->gambar);
        }

        $lapangan->delete();

        return redirect()->route('lapangan.index')
            ->with('success', 'Data lapangan berhasil dihapus!');
    }


    // =====================================
    // HALAMAN HOME PUBLIK
    // =====================================

    public function publicIndex()
    {
        $lapangans = LapanganOlahraga::latest()->get();

        return view('public.index', compact('lapangans'));
    }


    // =====================================
    // HALAMAN PROJECT + FITUR PENCARIAN
    // =====================================

    public function projectIndex(Request $request)
    {
        $query = LapanganOlahraga::query();

        // Memeriksa apakah pengunjung melakukan pencarian
        if ($request->filled('search')) {

            $search = $request->search;

            // Mencari berdasarkan nama, jenis, atau lokasi
            $query->where(function ($q) use ($search) {

                $q->where('nama_lapangan', 'like', "%{$search}%")
                  ->orWhere('jenis', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");

            });
        }

        $lapangans = $query->latest()->get();

        return view('public.project', compact('lapangans'));
    }


    // =====================================
    // EXPORT DATA LAPANGAN KE PDF
    // =====================================

    public function exportPdf()
    {
        $lapangans = LapanganOlahraga::all();

        $pdf = Pdf::loadView(
            'admin.lapangan.pdf',
            compact('lapangans')
        );

        return $pdf->download('laporan-lapangan-olahraga.pdf');
    }

}
