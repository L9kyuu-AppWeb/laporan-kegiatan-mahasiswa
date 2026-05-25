@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Data Kegiatan Mahasiswa</h2>
            <p class="text-slate-500">Kelola dan pantau laporan kegiatan mahasiswa</p>
        </div>
        <a href="{{ route('kegiatan.create') }}" class="inline-flex items-center px-5 py-2.5 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors shadow-sm">
            <span class="mr-2">+</span> Tambah Kegiatan
        </a>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
        <form action="{{ route('kegiatan.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Cari Kegiatan/Nama</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik keyword..." class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Kategori</label>
                <select name="kategori" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none appearance-none">
                    <option value="">Semua Kategori</option>
                    <option value="Rekognisi" {{ request('kategori') == 'Rekognisi' ? 'selected' : '' }}>Rekognisi</option>
                    <option value="Kompetisi" {{ request('kategori') == 'Kompetisi' ? 'selected' : '' }}>Kompetisi</option>
                    <option value="Sertifikasi" {{ request('kategori') == 'Sertifikasi' ? 'selected' : '' }}>Sertifikasi</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Tingkat</label>
                <select name="tingkat" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none appearance-none">
                    <option value="">Semua Tingkat</option>
                    <option value="International" {{ request('tingkat') == 'International' ? 'selected' : '' }}>International</option>
                    <option value="Nasional" {{ request('tingkat') == 'Nasional' ? 'selected' : '' }}>Nasional</option>
                    <option value="Provinsi" {{ request('tingkat') == 'Provinsi' ? 'selected' : '' }}>Provinsi</option>
                    <option value="Kota" {{ request('tingkat') == 'Kota' ? 'selected' : '' }}>Kota</option>
                    <option value="Lokal" {{ request('tingkat') == 'Lokal' ? 'selected' : '' }}>Lokal</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <button type="button" onclick="document.getElementById('filter-tanggal').classList.toggle('hidden')" class="text-xs font-semibold text-blue-600 uppercase hover:text-blue-800 transition-colors">
                    &#x25B6; Filter Tanggal
                </button>
            </div>
            <div id="filter-tanggal" class="hidden md:col-span-2 md:flex md:gap-4">
                <div class="flex-1">
                    <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Tanggal Mulai</label>
                    <input type="date" name="tanggal_start" value="{{ request('tanggal_start') }}" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
                <div class="flex-1">
                    <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Tanggal Selesai</label>
                    <input type="date" name="tanggal_end" value="{{ request('tanggal_end') }}" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
            </div>
            <div class="flex items-end space-x-2">
                <button type="submit" class="flex-1 bg-slate-800 text-white px-4 py-2 rounded-lg hover:bg-slate-900 transition-colors">Filter</button>
                <a href="{{ route('kegiatan.index') }}" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-200 transition-colors">Reset</a>
            </div>
        </form>
    </div>

    <!-- Data Cards (Full Width) -->
    <div class="grid grid-cols-1 gap-6">
        @forelse($kegiatans as $kegiatan)
            <div class="group bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl hover:border-blue-100 transition-all duration-300">
                <div class="flex flex-col lg:flex-row">
                    <!-- Section 1: Main Info & Content (Flexible Width) -->
                    <div class="p-8 flex-1">
                        <div class="flex flex-wrap items-center gap-3 mb-6">
                            <span class="inline-flex px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-blue-600 text-white shadow-lg shadow-blue-100">
                                {{ $kegiatan->kategori }}
                            </span>
                            <span class="inline-flex items-center text-xs font-bold text-slate-400">
                                <svg class="w-4 h-4 mr-1.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 00-2 2z"></path></svg>
                                {{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d M Y') }}
                            </span>
                        </div>

                        <div class="mb-8">
                            <h3 class="text-2xl font-black text-slate-800 leading-tight mb-3 group-hover:text-blue-600 transition-colors">
                                {{ $kegiatan->kegiatan }}
                            </h3>
                            <div class="flex flex-wrap items-center gap-x-6 gap-y-3 text-xs font-bold text-slate-400 uppercase tracking-tighter">
                                <span class="flex items-center"><span class="text-blue-500 mr-2">📍</span> {{ $kegiatan->tingkat }}</span>
                                <span class="flex items-center"><span class="text-blue-500 mr-2">🌐</span> {{ $kegiatan->pelaksanaan }}</span>
                                <span class="flex items-center"><span class="text-blue-500 mr-2">🏛️</span> {{ $kegiatan->program_studi }}</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Students Section -->
                            <div>
                                <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.2em] mb-4">Mahasiswa Terlibat</p>
                                <div class="flex items-center p-4 bg-slate-50 rounded-2xl border border-slate-100">
                                    <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-black text-sm mr-4 shadow-inner">
                                        {{ strtoupper(substr($kegiatan->nama, 0, 1)) }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-black text-slate-700 truncate">{{ $kegiatan->nama }}</p>
                                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-tight">Ketua / Individu</p>
                                    </div>
                                </div>
                                @if($kegiatan->kepesertaan == 'Kelompok' && $kegiatan->anggota)
                                    <div class="mt-5 pt-4 border-t border-slate-100">
                                        <div class="flex items-center justify-between mb-3">
                                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Anggota Kelompok</p>
                                            <span class="px-2 py-0.5 bg-blue-50 text-blue-600 text-[10px] font-black rounded-full border border-blue-100">
                                                {{ count($kegiatan->anggota) }} Orang
                                            </span>
                                        </div>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                            @foreach($kegiatan->anggota as $anggota)
                                                <div class="flex items-center p-2.5 bg-white border border-slate-100 rounded-xl shadow-sm hover:border-blue-200 transition-colors group/member">
                                                    <div class="w-6 h-6 rounded-lg bg-slate-50 text-slate-400 flex items-center justify-center text-[10px] font-bold mr-3 group-hover/member:bg-blue-50 group-hover/member:text-blue-500 transition-colors">
                                                        {{ strtoupper(substr($anggota, 0, 1)) }}
                                                    </div>
                                                    <span class="text-xs font-bold text-slate-600 truncate">{{ $anggota }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Additional Info -->
                            <div class="space-y-6">
                                @if($kegiatan->tempat)
                                <div>
                                    <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.2em] mb-2">Lokasi Detail</p>
                                    <p class="text-sm text-slate-600 font-medium leading-relaxed">{{ $kegiatan->tempat }}</p>
                                </div>
                                @endif
                                @if($kegiatan->keterangan)
                                <div>
                                    <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.2em] mb-2">Keterangan</p>
                                    <p class="text-xs text-slate-500 italic whitespace-pre-line break-words line-clamp-3">"{{ $kegiatan->keterangan }}"</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Status & Actions (Fixed Width on Desktop) -->
                    <div class="lg:w-80 p-8 bg-slate-50/50 border-t lg:border-t-0 lg:border-l border-slate-100 flex flex-col justify-between">
                        <div>
                            @if($kegiatan->biaya)
                            <div class="mb-8 p-5 bg-white rounded-2xl shadow-sm border border-slate-100">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Total Biaya</p>
                                <p class="text-2xl font-black text-emerald-600">
                                    <span class="text-xs font-bold mr-0.5">Rp</span>{{ number_format($kegiatan->biaya, 0, ',', '.') }}
                                </p>
                                @if($kegiatan->sumber_biaya)
                                    <p class="text-[10px] text-slate-400 font-bold italic mt-2">{{ $kegiatan->sumber_biaya }}</p>
                                @endif
                            </div>
                            @endif

                            <div class="space-y-6">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Status Dokumen</p>
                                <div class="grid grid-cols-3 lg:grid-cols-1 gap-3">
                                    @foreach(['surat_tugas' => 'S.Tugas', 'bukti_kegiatan' => 'Bukti', 'laporan' => 'Laporan'] as $field => $label)
                                        @php $status = $kegiatan->getDocumentStatus($field); @endphp
                                        <div class="flex flex-col lg:flex-row items-center justify-between p-3 rounded-xl {{ $status['uploaded'] ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }} border border-current border-opacity-10 transition-colors">
                                            <span class="text-[10px] font-black uppercase mb-1 lg:mb-0">{{ $label }}</span>
                                            <span class="text-[10px] font-black">{{ $status['uploaded'] ? 'COMPLETE' : 'MISSING' }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 flex items-center gap-3 w-full">
                            <a href="{{ route('kegiatan.edit', $kegiatan) }}" class="flex-1 inline-flex items-center justify-center h-12 bg-blue-600 text-white rounded-xl text-xs font-black uppercase tracking-wider hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-200 transition-all duration-300" style="min-width: 120px;">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5M16.5 3.5a2.121 2.121 0 013 3L11.707 16.707a1 1 0 01-.414.242l-3 1a1 1 0 01-1.213-1.213l1-3a1 1 0 01.242-.414L16.5 3.5z"></path></svg>
                                <span>EDIT DATA</span>
                            </a>
                            <form action="{{ route('kegiatan.destroy', $kegiatan) }}" method="POST" onsubmit="return confirm('Hapus data ini?')" class="flex-none">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-12 h-12 bg-red-50 text-red-500 border border-red-100 rounded-xl flex items-center justify-center hover:bg-red-500 hover:text-white transition-all duration-300 shadow-sm" title="Hapus Data">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white p-12 rounded-2xl border border-slate-100 text-center shadow-sm">
                <div class="flex flex-col items-center">
                    <span class="text-5xl mb-4 text-slate-200">📭</span>
                    <p class="text-slate-500 font-bold text-lg">Belum ada data kegiatan</p>
                    <p class="text-slate-400 text-sm max-w-xs mx-auto">Silakan tambahkan data baru menggunakan tombol "Tambah Kegiatan" di pojok kanan atas.</p>
                </div>
            </div>
        @endforelse
    </div>
    
    @if($kegiatans->hasPages())
    <div class="mt-8">
        {{ $kegiatans->links() }}
    </div>
    @endif
</div>
@endsection
