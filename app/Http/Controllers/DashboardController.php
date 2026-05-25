<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Kegiatan::count(),
            'kategori' => [
                'Rekognisi' => Kegiatan::where('kategori', 'Rekognisi')->count(),
                'Kompetisi' => Kegiatan::where('kategori', 'Kompetisi')->count(),
                'Sertifikasi' => Kegiatan::where('kategori', 'Sertifikasi')->count(),
            ],
            'tingkat' => [
                'International' => Kegiatan::where('tingkat', 'International')->count(),
                'Nasional' => Kegiatan::where('tingkat', 'Nasional')->count(),
                'Provinsi' => Kegiatan::where('tingkat', 'Provinsi')->count(),
                'Kota' => Kegiatan::where('tingkat', 'Kota')->count(),
                'Lokal' => Kegiatan::where('tingkat', 'Lokal')->count(),
            ],
            'dokumen' => [
                'surat_tugas' => Kegiatan::whereNotNull('surat_tugas')->where('surat_tugas', '!=', '')->count(),
                'bukti_kegiatan' => Kegiatan::whereNotNull('bukti_kegiatan')->where('bukti_kegiatan', '!=', '')->count(),
                'laporan' => Kegiatan::whereNotNull('laporan')->where('laporan', '!=', '')->count(),
            ],
            'incomplete_kegiatans' => Kegiatan::where(function ($query) {
                    $query->whereNull('surat_tugas')->orWhere('surat_tugas', '')
                          ->orWhereNull('bukti_kegiatan')->orWhere('bukti_kegiatan', '')
                          ->orWhereNull('laporan')->orWhere('laporan', '');
                })
                ->orderBy('tanggal', 'asc')
                ->limit(5)
                ->get()
        ];

        return view('dashboard', compact('stats'));
    }
}
