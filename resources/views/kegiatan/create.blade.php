@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Tambah Kegiatan Baru</h2>
            <p class="text-slate-500">Silakan isi formulir di bawah ini dengan benar</p>
        </div>
        <a href="{{ route('kegiatan.index') }}" class="text-slate-500 hover:text-slate-800 transition-colors flex items-center text-sm font-medium">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="p-4 bg-red-50 border border-red-100 text-red-700 rounded-xl text-sm">
            <p class="font-bold mb-1">Terjadi kesalahan:</p>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kegiatan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        
        <!-- Section 1: Data Mahasiswa -->
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
            <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center">
                <span class="w-8 h-8 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mr-3 text-sm">01</span>
                Data Mahasiswa
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label id="label-nama" class="block text-sm font-semibold text-slate-700">Nama Mahasiswa <span class="text-red-500">*</span></label>
                        <label class="flex items-center text-xs text-blue-600 font-medium cursor-pointer hover:text-blue-700 transition-colors">
                            <input type="checkbox" id="toggle-bulk" class="mr-1.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            Input Banyak Mahasiswa
                        </label>
                    </div>
                    <div id="container-nama">
                        <input type="text" name="nama" value="{{ old('nama') }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all" placeholder="Nama lengkap">
                    </div>
                    <p id="bulk-help" class="mt-2 text-[10px] text-slate-400 hidden italic">*Masukkan satu nama per baris untuk input banyak mahasiswa sekaligus</p>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Program Studi <span class="text-red-500">*</span></label>
                    <input type="text" name="program_studi" value="{{ old('program_studi', 'Teknologi Informasi') }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Tahun <span class="text-red-500">*</span></label>
                    <input type="number" name="tahun" value="{{ old('tahun', date('Y')) }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                </div>
            </div>

            <!-- Dynamic Group Members -->
            <div id="section-anggota" class="mt-8 hidden animate-fade-in">
                <div class="flex items-center justify-between mb-4">
                    <label class="block text-sm font-semibold text-slate-700">Anggota Kelompok</label>
                    <button type="button" id="add-member" class="text-xs font-bold text-blue-600 hover:text-blue-700 flex items-center">
                        <span class="mr-1">+</span> Tambah Anggota
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left" id="table-anggota">
                        <thead>
                            <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                                <th class="pb-2">Nama Anggota</th>
                                <th class="pb-2 text-right w-16">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="member-list" class="space-y-2">
                            <!-- JS rows here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Section 2: Detail Kegiatan -->
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
            <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center">
                <span class="w-8 h-8 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mr-3 text-sm">02</span>
                Detail Kegiatan
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Kegiatan <span class="text-red-500">*</span></label>
                    <input type="text" name="kegiatan" value="{{ old('kegiatan') }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all" placeholder="Contoh: Lomba Web Design Nasional">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Tempat Pelaksanaan</label>
                    <input type="text" name="tempat" value="{{ old('tempat') }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all" placeholder="Contoh: Jakarta / Zoom">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Sifat Pelaksanaan <span class="text-red-500">*</span></label>
                    <select name="pelaksanaan" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none appearance-none">
                        <option value="Offline" {{ old('pelaksanaan') == 'Offline' ? 'selected' : '' }}>Offline</option>
                        <option value="Online" {{ old('pelaksanaan') == 'Online' ? 'selected' : '' }}>Online</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                    <select name="kategori" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none appearance-none">
                        <option value="Rekognisi" {{ old('kategori') == 'Rekognisi' ? 'selected' : '' }}>Rekognisi</option>
                        <option value="Kompetisi" {{ old('kategori') == 'Kompetisi' ? 'selected' : '' }}>Kompetisi</option>
                        <option value="Sertifikasi" {{ old('kategori') == 'Sertifikasi' ? 'selected' : '' }}>Sertifikasi</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Tingkat <span class="text-red-500">*</span></label>
                    <select name="tingkat" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none appearance-none">
                        <option value="International" {{ old('tingkat') == 'International' ? 'selected' : '' }}>International</option>
                        <option value="Nasional" {{ old('tingkat') == 'Nasional' ? 'selected' : '' }}>Nasional</option>
                        <option value="Provinsi" {{ old('tingkat') == 'Provinsi' ? 'selected' : '' }}>Provinsi</option>
                        <option value="Kota" {{ old('tingkat') == 'Kota' ? 'selected' : '' }}>Kota</option>
                        <option value="Lokal" {{ old('tingkat') == 'Lokal' ? 'selected' : '' }}>Lokal</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Pelaksanaan <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Kepesertaan <span class="text-red-500">*</span></label>
                    <select name="kepesertaan" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none appearance-none">
                        <option value="Individu" {{ old('kepesertaan') == 'Individu' ? 'selected' : '' }}>Individu</option>
                        <option value="Kelompok" {{ old('kepesertaan') == 'Kelompok' ? 'selected' : '' }}>Kelompok</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Biaya Kegiatan (Rp)</label>
                    <input type="number" name="biaya" value="{{ old('biaya') }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all" placeholder="Contoh: 500000">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Sumber Biaya</label>
                    <input type="text" name="sumber_biaya" value="{{ old('sumber_biaya') }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all" placeholder="Contoh: Mandiri / Kampus">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Keterangan Tambahan</label>
                    <textarea name="keterangan" rows="3" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all" placeholder="Informasi tambahan lainnya...">{{ old('keterangan') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Section 3: Upload Dokumen -->
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
            <h3 class="text-lg font-bold text-slate-800 mb-2 flex items-center">
                <span class="w-8 h-8 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mr-3 text-sm">03</span>
                Upload Dokumen
            </h3>
            <p class="text-xs text-slate-400 mb-6 ml-11">Format: PDF, JPG, PNG (Maksimal 5MB per file)</p>
            
            <div class="space-y-6 ml-11">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Surat Tugas</label>
                    <input type="file" name="surat_tugas" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Bukti Kegiatan</label>
                    <input type="file" name="bukti_kegiatan" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Laporan</label>
                    <input type="file" name="laporan" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all">
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex items-center justify-end space-x-4">
            <button type="reset" class="px-6 py-2.5 text-slate-600 font-semibold rounded-xl hover:bg-slate-100 transition-colors">Reset</button>
            <button type="submit" class="px-8 py-2.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-md shadow-blue-200 transition-all active:scale-95">Simpan Data</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const kepesertaanSelect = document.querySelector('select[name="kepesertaan"]');
        const sectionAnggota = document.getElementById('section-anggota');
        const labelNama = document.getElementById('label-nama');
        const memberList = document.getElementById('member-list');
        const addMemberBtn = document.getElementById('add-member');

        const toggleBulk = document.getElementById('toggle-bulk');
        const containerNama = document.getElementById('container-nama');
        const bulkHelp = document.getElementById('bulk-help');

        function toggleGroupSection() {
            if (kepesertaanSelect.value === 'Kelompok') {
                sectionAnggota.classList.remove('hidden');
                labelNama.innerHTML = 'Nama Ketua / Perwakilan <span class="text-red-500">*</span>';
                
                // Disable bulk when group is selected
                toggleBulk.checked = false;
                toggleBulk.disabled = true;
                toggleBulk.parentElement.classList.add('opacity-50', 'cursor-not-allowed');
                handleBulkToggle();

                if (memberList.children.length === 0) {
                    addMemberRow();
                }
            } else {
                sectionAnggota.classList.add('hidden');
                labelNama.innerHTML = 'Nama Mahasiswa <span class="text-red-500">*</span>';
                
                toggleBulk.disabled = false;
                toggleBulk.parentElement.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }

        function handleBulkToggle() {
            if (toggleBulk.checked) {
                containerNama.innerHTML = `<textarea name="nama" required rows="5" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all" placeholder="Contoh:\nBudi Santoso\nAni Wijaya\nCitra Lestari"></textarea>`;
                bulkHelp.classList.remove('hidden');
            } else {
                containerNama.innerHTML = `<input type="text" name="nama" value="{{ old('nama') }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all" placeholder="Nama lengkap">`;
                bulkHelp.classList.add('hidden');
            }
        }

        function addMemberRow(value = '') {
            const tr = document.createElement('tr');
            tr.className = 'group animate-fade-in';
            tr.innerHTML = `
                <td class="py-2 pr-4">
                    <input type="text" name="anggota[]" value="${value}" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition-all" placeholder="Nama anggota...">
                </td>
                <td class="py-2 text-right">
                    <button type="button" class="remove-member p-2 text-red-400 hover:text-red-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </td>
            `;
            memberList.appendChild(tr);

            tr.querySelector('.remove-member').addEventListener('click', function() {
                tr.remove();
            });
        }

        kepesertaanSelect.addEventListener('change', toggleGroupSection);
        toggleBulk.addEventListener('change', handleBulkToggle);
        addMemberBtn.addEventListener('click', () => addMemberRow());

        // Initial check
        toggleGroupSection();
    });
</script>
@endpush
