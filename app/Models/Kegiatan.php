<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'anggota',
        'program_studi',
        'tahun',
        'kategori',
        'tanggal',
        'tingkat',
        'kegiatan',
        'tempat',
        'pelaksanaan',
        'biaya',
        'sumber_biaya',
        'kepesertaan',
        'keterangan',
        'surat_tugas',
        'bukti_kegiatan',
        'laporan',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'anggota' => 'array',
        ];
    }

    /**
     * Get the status of a document.
     */
    public function getDocumentStatus($field): array
    {
        $hasFile = !empty($this->{$field});
        return [
            'status' => $hasFile ? 'Selesai' : 'Belum',
            'badge' => $hasFile ? 'bg-green-100 text-green-800 border-green-200' : 'bg-red-100 text-red-800 border-red-200',
            'icon' => $hasFile ? '✅' : '❌',
            'uploaded' => $hasFile
        ];
    }
}
