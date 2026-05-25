<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KegiatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Kegiatan::query();

        // Search
        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('kegiatan', 'like', '%' . $request->search . '%')
                  ->orWhere('keterangan', 'like', '%' . $request->search . '%');
            });
        }

        // Filter Kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Filter Tingkat
        if ($request->filled('tingkat')) {
            $query->where('tingkat', $request->tingkat);
        }

        // Filter Tanggal Between
        if ($request->filled('tanggal_start') && $request->filled('tanggal_end')) {
            $query->whereBetween('tanggal', [$request->tanggal_start, $request->tanggal_end]);
        } elseif ($request->filled('tanggal_start')) {
            $query->where('tanggal', '>=', $request->tanggal_start);
        } elseif ($request->filled('tanggal_end')) {
            $query->where('tanggal', '<=', $request->tanggal_end);
        }

        $kegiatans = $query->orderBy('tanggal', 'desc')->paginate(10)->withQueryString();

        return view('kegiatan.index', compact('kegiatans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kegiatan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string',
            'anggota' => 'nullable|array',
            'anggota.*' => 'nullable|string|max:255',
            'program_studi' => 'required|string|max:255',
            'tahun' => 'required|integer',
            'kategori' => 'required|in:Rekognisi,Kompetisi,Sertifikasi',
            'tanggal' => 'required|date',
            'tingkat' => 'required|in:International,Nasional,Provinsi,Kota,Lokal',
            'kegiatan' => 'required|string|max:255',
            'tempat' => 'nullable|string|max:255',
            'pelaksanaan' => 'required|in:Offline,Online',
            'biaya' => 'nullable|numeric|min:0',
            'sumber_biaya' => 'nullable|string|max:255',
            'kepesertaan' => 'required|in:Individu,Kelompok',
            'keterangan' => 'nullable|string',
            'surat_tugas' => 'nullable|file|mimes:pdf,jpg,png|max:5120',
            'bukti_kegiatan' => 'nullable|file|mimes:pdf,jpg,png|max:5120',
            'laporan' => 'nullable|file|mimes:pdf,jpg,png|max:5120',
        ]);

        $commonData = $request->except(['nama', 'surat_tugas', 'bukti_kegiatan', 'laporan']);
        
        // Clean up empty members if Individu
        if ($request->kepesertaan == 'Individu') {
            $commonData['anggota'] = null;
        } else {
            // Filter out empty strings from anggota
            $commonData['anggota'] = array_filter($request->input('anggota', []), fn($value) => !is_null($value) && $value !== '');
        }

        // Handle File Uploads (same for all if bulk)
        if ($request->hasFile('surat_tugas')) {
            $commonData['surat_tugas'] = $request->file('surat_tugas')->store('kegiatan/surat_tugas', 'public');
        }
        if ($request->hasFile('bukti_kegiatan')) {
            $commonData['bukti_kegiatan'] = $request->file('bukti_kegiatan')->store('kegiatan/bukti_kegiatan', 'public');
        }
        if ($request->hasFile('laporan')) {
            $commonData['laporan'] = $request->file('laporan')->store('kegiatan/laporan', 'public');
        }

        // Handle Bulk Nama
        $namaInput = $request->input('nama');
        // Split by new line and filter empty
        $names = array_filter(explode("\n", str_replace("\r", "", $namaInput)), fn($value) => trim($value) !== '');
        
        if (count($names) > 1) {
            foreach ($names as $name) {
                $recordData = array_merge($commonData, ['nama' => trim($name)]);
                Kegiatan::create($recordData);
            }
            return redirect()->route('kegiatan.index')->with('success', count($names) . ' data kegiatan berhasil ditambahkan.');
        } else {
            $recordData = array_merge($commonData, ['nama' => trim($names[0] ?? $namaInput)]);
            Kegiatan::create($recordData);
            return redirect()->route('kegiatan.index')->with('success', 'Data kegiatan berhasil ditambahkan.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($kegiatan)
    {
        if (!$kegiatan instanceof Kegiatan) {
            $kegiatan = Kegiatan::findOrFail($kegiatan);
        }
        return view('kegiatan.edit', compact('kegiatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $kegiatan)
    {
        if (!$kegiatan instanceof Kegiatan) {
            $kegiatan = Kegiatan::findOrFail($kegiatan);
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'anggota' => 'nullable|array',
            'anggota.*' => 'nullable|string|max:255',
            'program_studi' => 'required|string|max:255',
            'tahun' => 'required|integer',
            'kategori' => 'required|in:Rekognisi,Kompetisi,Sertifikasi',
            'tanggal' => 'required|date',
            'tingkat' => 'required|in:International,Nasional,Provinsi,Kota,Lokal',
            'kegiatan' => 'required|string|max:255',
            'tempat' => 'nullable|string|max:255',
            'pelaksanaan' => 'required|in:Offline,Online',
            'biaya' => 'nullable|numeric|min:0',
            'sumber_biaya' => 'nullable|string|max:255',
            'kepesertaan' => 'required|in:Individu,Kelompok',
            'keterangan' => 'nullable|string',
            'surat_tugas' => 'nullable|file|mimes:pdf,jpg,png|max:5120',
            'bukti_kegiatan' => 'nullable|file|mimes:pdf,jpg,png|max:5120',
            'laporan' => 'nullable|file|mimes:pdf,jpg,png|max:5120',
        ]);

        $data = $request->except(['surat_tugas', 'bukti_kegiatan', 'laporan']);
        
        // Clean up empty members if Individu
        if ($request->kepesertaan == 'Individu') {
            $data['anggota'] = null;
        } else {
            // Filter out empty strings from anggota
            $data['anggota'] = array_filter($request->input('anggota', []), fn($value) => !is_null($value) && $value !== '');
        }

        // Handle File Uploads
        if ($request->hasFile('surat_tugas')) {
            if ($kegiatan->surat_tugas) Storage::disk('public')->delete($kegiatan->surat_tugas);
            $data['surat_tugas'] = $request->file('surat_tugas')->store('kegiatan/surat_tugas', 'public');
        }
        if ($request->hasFile('bukti_kegiatan')) {
            if ($kegiatan->bukti_kegiatan) Storage::disk('public')->delete($kegiatan->bukti_kegiatan);
            $data['bukti_kegiatan'] = $request->file('bukti_kegiatan')->store('kegiatan/bukti_kegiatan', 'public');
        }
        if ($request->hasFile('laporan')) {
            if ($kegiatan->laporan) Storage::disk('public')->delete($kegiatan->laporan);
            $data['laporan'] = $request->file('laporan')->store('kegiatan/laporan', 'public');
        }

        $kegiatan->update($data);

        return redirect()->route('kegiatan.index')->with('success', 'Data kegiatan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($kegiatan)
    {
        if (!$kegiatan instanceof Kegiatan) {
            $kegiatan = Kegiatan::findOrFail($kegiatan);
        }

        // Delete files
        if ($kegiatan->surat_tugas) Storage::disk('public')->delete($kegiatan->surat_tugas);
        if ($kegiatan->bukti_kegiatan) Storage::disk('public')->delete($kegiatan->bukti_kegiatan);
        if ($kegiatan->laporan) Storage::disk('public')->delete($kegiatan->laporan);

        $kegiatan->delete();

        return redirect()->route('kegiatan.index')->with('success', 'Data kegiatan berhasil dihapus.');
    }
}
