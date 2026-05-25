@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Page Header -->
    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Dashboard Statistik</h2>
            <p class="text-slate-500">Ringkasan data laporan kegiatan mahasiswa</p>
        </div>
        <div class="text-sm text-slate-400">
            Terakhir diperbarui: {{ now()->format('d M Y, H:i') }}
        </div>
    </div>

    <!-- Main Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Reports -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center">
            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center text-2xl mr-4">
                📄
            </div>
            <div>
                <p class="text-sm text-slate-500 font-medium">Total Laporan</p>
                <h3 class="text-2xl font-bold text-slate-800">{{ $stats['total'] }}</h3>
            </div>
        </div>

        <!-- Rekognisi -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center">
            <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center text-2xl mr-4">
                🎓
            </div>
            <div>
                <p class="text-sm text-slate-500 font-medium">Rekognisi</p>
                <h3 class="text-2xl font-bold text-slate-800">{{ $stats['kategori']['Rekognisi'] }}</h3>
            </div>
        </div>

        <!-- Kompetisi -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center">
            <div class="w-12 h-12 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center text-2xl mr-4">
                🏆
            </div>
            <div>
                <p class="text-sm text-slate-500 font-medium">Kompetisi</p>
                <h3 class="text-2xl font-bold text-slate-800">{{ $stats['kategori']['Kompetisi'] }}</h3>
            </div>
        </div>

        <!-- Sertifikasi -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center">
            <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center text-2xl mr-4">
                📜
            </div>
            <div>
                <p class="text-sm text-slate-500 font-medium">Sertifikasi</p>
                <h3 class="text-2xl font-bold text-slate-800">{{ $stats['kategori']['Sertifikasi'] }}</h3>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Activity Levels -->
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
            <h3 class="text-lg font-bold text-slate-800 mb-6">Statistik Tingkat Kegiatan</h3>
            <div class="space-y-4">
                @foreach($stats['tingkat'] as $tingkat => $count)
                    @php
                        $percentage = $stats['total'] > 0 ? ($count / $stats['total']) * 100 : 0;
                        $color = match($tingkat) {
                            'International' => 'bg-indigo-500',
                            'Nasional' => 'bg-blue-500',
                            'Provinsi' => 'bg-cyan-500',
                            'Kota' => 'bg-emerald-500',
                            'Lokal' => 'bg-slate-400',
                            default => 'bg-slate-300'
                        };
                    @endphp
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-medium text-slate-700">{{ $tingkat }}</span>
                            <span class="text-slate-500">{{ $count }} ({{ number_format($percentage, 1) }}%)</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2.5">
                            <div class="{{ $color }} h-2.5 rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Activities with Incomplete Documents -->
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
            <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center justify-between">
                Laporan Belum Lengkap
                <span class="text-xs font-normal text-slate-400 bg-slate-50 px-2 py-1 rounded">Prioritas Terlama</span>
            </h3>
            <div class="space-y-4">
                @forelse($stats['incomplete_kegiatans'] as $kegiatan)
                    <div class="p-4 rounded-xl border border-slate-50 bg-slate-50/50 hover:bg-slate-50 transition-colors">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <h4 class="text-sm font-bold text-slate-800">{{ $kegiatan->nama }}</h4>
                                <p class="text-xs text-slate-500 truncate w-48 md:w-64">{{ $kegiatan->kegiatan }}</p>
                            </div>
                            <a href="{{ route('kegiatan.edit', $kegiatan) }}" class="text-[10px] font-bold text-blue-600 hover:underline bg-white px-2 py-1 rounded border border-blue-100">
                                Lengkapi
                            </a>
                        </div>
                        <div class="flex flex-wrap gap-2 mt-3">
                            @foreach(['surat_tugas' => 'S.Tugas', 'bukti_kegiatan' => 'Bukti', 'laporan' => 'Laporan'] as $field => $label)
                                @php $status = $kegiatan->getDocumentStatus($field); @endphp
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium {{ $status['uploaded'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $status['icon'] }} {{ $label }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-12 text-center">
                        <span class="text-4xl mb-4">✨</span>
                        <p class="text-sm font-medium text-slate-500">Semua dokumen sudah lengkap!</p>
                        <p class="text-xs text-slate-400">Tidak ada laporan yang perlu dilengkapi saat ini.</p>
                    </div>
                @endforelse
            </div>
            
            @if($stats['incomplete_kegiatans']->count() > 0)
            <div class="mt-6 pt-6 border-t border-slate-100">
                <a href="{{ route('kegiatan.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 flex items-center justify-center">
                    Lihat Semua Data Kegiatan
                    <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
