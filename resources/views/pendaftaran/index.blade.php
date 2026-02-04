<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online | {{ $sekolah->nama_sekolah }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }

        /* CSS MURNI UNTUK MEMAKSA TOMBOL CHOOSE FILE BERUBAH */
        .file-upload-input {
            display: block;
            width: 100%;
            font-size: 0.875rem;
            color: #64748b;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            padding: 4px;
            background-color: white;
            transition: all 0.2s;
            cursor: pointer;
        }

        /* Target semua browser (Chrome, Edge, Safari, Firefox) */
        .file-upload-input::-webkit-file-upload-button,
        .file-upload-input::file-selector-button {
            margin-right: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            border: 0;
            font-size: 0.875rem;
            font-weight: 700;
            background-color: #eef2ff; /* indigo-50 */
            color: #4338ca;            /* indigo-700 */
            cursor: pointer;
            transition: all 0.2s;
        }

        .file-upload-input::-webkit-file-upload-button:hover,
        .file-upload-input::file-selector-button:hover {
            background-color: #e0e7ff; /* indigo-100 */
        }

        /* Warna khusus untuk border di area pindahan */
        .file-upload-input.\!border-amber-300 {
            border-color: #fcd34d !important;
        }

        select:not([value=""]):not(:placeholder-shown) + label,
        select:not(:empty):focus + label,
        select.valid + label {
            top: -0.875rem !important;
            left: 1rem !important;
            font-size: 0.875rem !important;
            color: #4f46e5 !important; /* Indigo 600 */
            font-weight: 700 !important;
            background-color: white !important;
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
            z-index: 20;
        }

        /* Tambahkan di dalam tag style Anda */
        body {
            padding-top: 5.5rem !important; /* Ruang untuk navbar setinggi 16 (4rem) */
        }

        /* Animasi muncul dari bawah untuk Mobile */
        @media (max-width: 640px) {
            #statusModal:not(.hidden) .relative {
                animation: slideUp 0.4s ease-out;
            }
        }

        @keyframes slideUp {
            from { transform: translateY(100%); }
            to { transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-slate-50 antialiased min-h-screen py-12 px-4">
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-md border-b border-slate-200">
        <div class="max-w-4xl mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white font-bold text-xs">PPDB</div>
                <span class="text-slate-800 font-bold text-sm hidden sm:block">PPDB Online</span>
            </div>

            <button onclick="openStatusModal()" class="flex items-center gap-2 px-4 py-2 bg-indigo-50 border border-indigo-100 rounded-full text-indigo-600 font-bold text-xs sm:text-sm hover:bg-indigo-600 hover:text-white transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <span>Cek Status</span>
            </button>
        </div>
    </nav>

    <div id="statusModal" class="fixed inset-0 z-[60] hidden">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeStatusModal()"></div>
        
        <div class="relative flex items-center justify-center min-h-screen p-4">
            <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden transform transition-all">
                <div class="p-8 text-center">
                    <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900">Lacak Pendaftaran</h3>
                    <p class="text-slate-500 mt-1">Masukkan ID Pendaftaran Anda (contoh: 202697XXXX)</p>
                    
                    <form action="{{ route('pendaftaran.check') }}" method="GET" class="mt-6">
                        <div class="relative group">
                            <input type="text" name="id_daftar" id="id_daftar_input" 
                                class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl outline-none focus:border-indigo-500 focus:bg-white transition-all text-center font-mono text-xl tracking-widest uppercase"
                                placeholder="Ketik ID Disini..." required>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-3 mt-6">
                            <button type="button" onclick="closeStatusModal()" class="px-6 py-3 bg-slate-100 text-slate-600 font-bold rounded-xl hover:bg-slate-200 transition-all">Batal</button>
                            <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all">Cek Sekarang</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-10">
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Pendaftaran Siswa Baru</h1>
            <p class="mt-2 text-lg text-indigo-600 font-bold uppercase tracking-widest">{{ $sekolah->nama_sekolah }}</p>
            <p class="text-slate-900 tracking-widest">{{ $sekolah->alamat }}</p>
        </div>
        @if ($errors->any())
            <div class="p-4 mb-6 bg-red-100 border-l-4 border-red-500 text-red-700">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if (session('success'))
            <div class="p-6 bg-indigo-50 border-2 border-indigo-200 rounded-2xl mb-8 text-center">
                <p class="text-slate-600 mb-2">Pendaftaran Berhasil! Simpan ID Anda:</p>
                <span class="text-3xl font-mono font-black text-indigo-700 tracking-widest">
                    {{ session('success') }}
                </span>
            </div>
        @endif

        <form action="{{ route('pendaftaran.store', $slug) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <!-- STEP 1: PILIH JALUR (Tampilan Card Modern) -->
            <div class="bg-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] ring-1 ring-slate-200 rounded-2xl p-8 mb-8">
                <label class="block text-center text-xs font-bold text-slate-400 uppercase tracking-widest mb-6">Pilih Jalur Pendaftaran Terlebih Dahulu</label>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <label class="relative flex cursor-pointer rounded-2xl border-2 border-slate-100 bg-white p-6 shadow-sm hover:border-indigo-200 transition-all group has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50/50">
                        <input type="radio" name="status_daftar" value="Baru" class="sr-only" onclick="showForm(this.value)">
                        <span class="flex flex-1 items-center">
                            <span class="flex flex-col">
                                <span class="block text-lg font-bold text-slate-900 group-hover:text-indigo-600">Siswa Baru</span>
                                <span class="text-xs text-slate-500 italic">Mendaftar Sebagai Siswa Baru</span>
                            </span>
                        </span>
                    </label>

                    <label class="relative flex cursor-pointer rounded-2xl border-2 border-slate-100 bg-white p-6 shadow-sm hover:border-indigo-200 transition-all group has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50/50">
                        <input type="radio" name="status_daftar" value="Pindahan" class="sr-only" onclick="showForm(this.value)">
                        <span class="flex flex-1 items-center">
                            <span class="flex flex-col">
                                <span class="block text-lg font-bold text-slate-900 group-hover:text-indigo-600">Siswa Pindahan</span>
                                <span class="text-xs text-slate-500 italic">Mutasi dari Sekolah Lain (Antar kelas)</span>
                            </span>
                        </span>
                    </label>
                </div>
            </div>

            <!-- STEP 2: KONTEN FORM (HIDDEN AWALNYA) -->
            <div id="main-form-content" class="hidden space-y-8 opacity-0 transition-opacity duration-500">
                
                <!-- Identitas Mewah (Floating Label & Iconic) -->
                <div class="bg-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] ring-1 ring-slate-200 rounded-2xl overflow-hidden">
                    <div class="bg-gradient-to-r from-indigo-50 to-white px-8 py-5 border-b border-slate-100">
                        <h2 class="text-lg font-bold text-slate-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            Identitas Calon Siswa
                        </h2>
                    </div>
                    <!-- Kontainer Utama (Grid Tunggal untuk Semua) -->
                    <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- INPUT LAINNYA DI ATAS (Misal: Nama, NISN, dll) -->

                        @if($jalurdaftar->count() > 0 && $jurusans->count() > 0)
                        <!-- BARIS KHUSUS: JALUR, JURUSAN, BIAYA (MEMAKAN 2 KOLOM PENUH) -->
                        <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-6">
                            
                            <!-- KOLOM 1: JALUR -->
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 z-10">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L16 4m0 13V4m0 0L9 7"></path>
                                    </svg>
                                </div>
                                <select name="jalur_pendaftaran_id" id="jalur_pendaftaran_id" 
                                    class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 appearance-none cursor-pointer" required>
                                    <option value="" hidden></option>
                                    @foreach($jalurdaftar as $jalur)
                                        <option value="{{ $jalur->id }}" {{ old('jalur_pendaftaran_id') == $jalur->id ? 'selected' : '' }}>
                                            {{ Str::upper($jalur->nama_jalur) }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="jalur_pendaftaran_id" class="absolute left-12 top-4 text-slate-400 transition-all pointer-events-none peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded">Pilih Jalur</label>
                            </div>

                            <!-- KOLOM 2: JURUSAN -->
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 z-10">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                        <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path>
                                    </svg>
                                </div>
                                <select name="jurusan_id" id="jurusan_id" onchange="updateBiaya()"
                                    class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 appearance-none cursor-pointer" required>
                                    <option value="" hidden></option>
                                    @foreach($jurusans as $j)
                                        <option value="{{ $j->id }}" data-biaya="{{ number_format($j->biaya_pendaftaran, 0, ',', '.') }}" {{ old('jurusan_id') == $j->id ? 'selected' : '' }}>
                                            {{ Str::upper($j->nama_jurusan) }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="jurusan_id" class="absolute left-12 top-4 text-slate-400 transition-all pointer-events-none peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded">Pilih Jurusan</label>
                            </div>

                            <!-- KOLOM 3: BIAYA -->
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 z-10">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                                <input type="text" id="display_biaya" readonly
                                    class="peer w-full pl-12 pr-4 py-4 bg-slate-100 border-2 border-slate-100 rounded-xl outline-none transition-all text-slate-500 cursor-not-allowed font-bold"
                                    placeholder=" ">
                                <label class="absolute left-12 -top-3.5 text-sm text-indigo-600 font-bold bg-white px-2 rounded">Biaya Daftar</label>
                            </div>

                            <!-- KETERANGAN (DIPAKSA KE KOLOM 3 / KANAN) -->
                            <div class="md:col-span-3 text-right">
                                <p class="text-[10px] text-red-600 italic -mt-2">
                                    *Biaya Pendaftaran tidak dapat dikembalikan dengan alasan apapun.
                                </p>
                            </div>
                        </div>
                        @endif
                    </div>
                     <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">   
                        <!-- BARIS 1: NAMA LENGKAP -->
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                            </div>
                            <input type="text" name="nama_lengkap" id="nama_lengkap" value="{{ old('nama_lengkap') }}" class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 placeholder-transparent" placeholder="Nama Lengkap" required>
                            <label for="nama_lengkap" class="absolute left-12 top-4 text-slate-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:top-4 peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded">Nama Lengkap Siswa</label>
                        </div>

                        <!-- BARIS 1: NISN -->
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <input type="text" name="nisn" id="nisn" value="{{ old('nisn') }}" class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 placeholder-transparent" placeholder="NISN" required>
                            <label for="nisn" class="absolute left-12 top-4 text-slate-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:top-4 peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded">NISN (10 Digit)</label>
                        </div>

                        <!-- BARIS 3: EMAIL AKTIF -->
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                            </div>
                            <input type="email" name="email_aktif" id="email_aktif" value="{{ old('email_aktif') }}" class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 placeholder-transparent" placeholder="Email" required>
                            <label for="email_aktif" class="absolute left-12 top-4 text-slate-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:top-4 peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded">Email Aktif</label>
                        </div>

                        <!-- BARIS 3: NOMOR SELULER -->
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <input type="text" name="seluler_aktif" id="seluler_aktif" value="{{ old('seluler_aktif') }}" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, '');" class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 placeholder-transparent" placeholder="628..." required>
                            <label for="seluler_aktif" class="absolute left-12 top-4 text-slate-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:top-4 peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded">Nomor Seluler (6281234...)</label>
                        </div>                       

                        <!-- BARIS: TEMPAT & TANGGAL LAHIR -->
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <input type="text" name="tempat_lahir" id="tempat_lahir" value="{{ old('tempat_lahir') }}" class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 placeholder-transparent" placeholder="Tempat Lahir" required>
                            <label for="tempat_lahir" class="absolute left-12 top-4 text-slate-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:top-4 peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded">Tempat Lahir</label>
                        </div>

                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <input type="date" name="tgl_lahir" id="tgl_lahir" value="{{ old('tgl_lahir') }}" class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10" required>
                            <label for="tgl_lahir" class="absolute left-12 -top-3.5 text-sm text-indigo-600 font-bold bg-white px-2 rounded">Tanggal Lahir</label>
                        </div>

                        <!-- BARIS: AGAMA & JENIS KELAMIN -->
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 z-10">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-7.714 2.143L11 21l-2.286-6.857L1 12l7.714-2.143L11 3z"></path></svg>
                            </div>
                            <select name="agama" id="agama" class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 appearance-none cursor-pointer" required>
                                <option value="" hidden></option>
                                <option value="Islam" {{ old('agama') == 'Islam' ? 'selected' : '' }}>ISLAM</option>
                                <option value="Protestan" {{ old('agama') == 'Protestan' ? 'selected' : '' }}>PROTESTAN</option>
                                <option value="Katolik" {{ old('agama') == 'Katolik' ? 'selected' : '' }}>KATOLIK</option>
                                <option value="Hindu" {{ old('agama') == 'Hindu' ? 'selected' : '' }}>HINDU</option>
                                <option value="Budha" {{ old('agama') == 'Budha' ? 'selected' : '' }}>BUDHA</option>
                                <option value="Konghucu" {{ old('agama') == 'Konghucu' ? 'selected' : '' }}>KONGHUCU</option>
                            </select>
                            <label for="agama" class="absolute left-12 top-4 text-slate-400 transition-all pointer-events-none peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded">Agama</label>
                        </div>

                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 z-10">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            </div>
                            <select name="jenis_kelamin" id="jenis_kelamin" class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 appearance-none cursor-pointer" required>
                                <option value="" hidden></option>
                                <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>LAKI-LAKI</option>
                                <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>PEREMPUAN</option>
                            </select>
                            <label for="jenis_kelamin" class="absolute left-12 top-4 text-slate-400 transition-all pointer-events-none peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded">Jenis Kelamin</label>
                        </div>
                        <!-- BARIS 2: ALAMAT LENGKAP (FULL 1 BARIS) -->
                        <div class="md:col-span-2 relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            </div>
                            <input type="text" name="alamatsiswa" id="alamatsiswa" value="{{ old('alamatsiswa') }}" class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 placeholder-transparent" placeholder="Alamat" required>
                            <label for="alamatsiswa" class="absolute left-12 top-4 text-slate-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:top-4 peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded">Alamat Lengkap (Jalan, No. Rumah, RT/RW)</label>
                        </div>

                    </div>
                    

                    <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Dropdown Provinsi -->
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 z-10">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.6 9h16.8M3.6 15h16.8" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3a15.3 15.3 0 014.5 9 15.3 15.3 0 01-4.5 9 15.3 15.3 0 01-4.5-9A15.3 15.3 0 0112 3z" />
                                </svg>
                            </div>
                            <select id="provinsi" name="provinsi" class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 appearance-none cursor-pointer">
                                <option value="" hidden></option>
                                @foreach($provinces as $code => $name)
                                    <option value="{{ $name }}" data-id="{{ $code }}">{{ $name }}</option>
                                @endforeach
                            </select>
                            <label for="provinsi" class="absolute left-12 top-4 text-slate-400 transition-all pointer-events-none peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded @if(old('provinsi')) -top-3.5 left-4 text-sm text-indigo-600 font-bold @endif">Pilih Provinsi</label>
                        </div>

                        <!-- Dropdown Kabupaten -->
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 z-10">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <select id="kabupaten" name="kabupaten" disabled class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 appearance-none cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                                <option value="" hidden></option>
                            </select>
                            <label for="kabupaten" class="absolute left-12 top-4 text-slate-400 transition-all pointer-events-none peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded">Pilih Kabupaten</label>
                        </div>

                        <!-- Dropdown Kecamatan -->
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 z-10">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7l5-2.5 5.553 2.776a1 1 0 01.447.894v10.764a1 1 0 01-1.447.894L14 17l-5 3z" />
                                </svg>
                            </div>
                            <select id="kecamatan" name="kecamatan" disabled class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 appearance-none cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                                <option value="" hidden></option>
                            </select>
                            <label for="kecamatan" class="absolute left-12 top-4 text-slate-400 transition-all pointer-events-none peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded">Pilih Kecamatan</label>
                        </div>

                        <!-- Dropdown Kelurahan & Kode Pos -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Kelurahan -->
                            <div class="relative group">
                                <!-- SVG ditempatkan di sini -->
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 z-10">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                    </svg>
                                </div>
                                
                                <!-- Tambahkan pl-12 agar teks bergeser ke kanan setelah ikon -->
                                <select id="kelurahan" name="kelurahan" disabled class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 appearance-none cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                                    <option value="" hidden></option>
                                </select>
                                
                                <!-- Label bergeser ke left-12 agar sejajar dengan teks select -->
                                <label for="kelurahan" class="absolute left-12 top-4 text-slate-400 transition-all pointer-events-none peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded">Kelurahan</label>
                            </div>

                            <!-- Kode Pos -->
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 z-10">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                    </svg>
                                </div>
                                <input type="number" id="kode_pos" name="kode_pos" readonly class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 placeholder-transparent">
                                <label for="kode_pos" class="absolute left-12 top-4 text-slate-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:top-4 peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded">Kode Pos</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] ring-1 ring-slate-200 rounded-2xl overflow-hidden">
                    <div class="bg-gradient-to-r from-indigo-50 to-white px-8 py-5 border-b border-slate-100">
                        <h2 class="text-lg font-bold text-slate-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            Identitas Orang Tua/Wali
                        </h2>
                    </div>
                    <!-- Kontainer Utama (Grid Tunggal untuk Semua) -->
                    <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- BARIS 1: NAMA AYAH -->
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                            </div>
                            <input type="text" name="nama_ayah" id="nama_ayah" value="{{ old('nama_ayah') }}" class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 placeholder-transparent" placeholder="Nama Ayah" required>
                            <label for="nama_ayah" class="absolute left-12 top-4 text-slate-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:top-4 peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded">Nama Ayah</label>
                        </div>

                        <!-- BARIS 1: PEKERJAAN AYAH -->
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <input type="text" name="pekerjaan_ayah" id="pekerjaan_ayah" value="{{ old('pekerjaan_ayah') }}" class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 placeholder-transparent" placeholder="pekerjaan_ayah" required>
                            <label for="pekerjaan_ayah" class="absolute left-12 top-4 text-slate-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:top-4 peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded">Pekerjaan Ayah</label>
                        </div>
                    </div>
                    <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- BARIS 1: NAMA AYAH -->
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                            </div>
                            <input type="text" name="nama_ibu" id="nama_ibu" value="{{ old('nama_ibu') }}" class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 placeholder-transparent" placeholder="nama_ibu" required>
                            <label for="nama_ibu" class="absolute left-12 top-4 text-slate-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:top-4 peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded">Nama Ibu</label>
                        </div>

                        <!-- BARIS 1: PEKERJAAN AYAH -->
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <input type="text" name="pekerjaan_ibu" id="pekerjaan_ibu" value="{{ old('pekerjaan_ibu') }}" class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 placeholder-transparent" placeholder="pekerjaan_ibu" required>
                            <label for="pekerjaan_ibu" class="absolute left-12 top-4 text-slate-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:top-4 peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded">Pekerjaan Ibu</label>
                        </div>
                    </div>
                    <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- BARIS 3: NOMOR SELULER -->
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <input type="text" name="no_telp_ayah" id="no_telp_ayah" value="{{ old('no_telp_ayah') }}" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, '');" class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 placeholder-transparent" placeholder="628..." required>
                            <label for="no_telp_ayah" class="absolute left-12 top-4 text-slate-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:top-4 peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded">No Tlp Ayah (6281234...)</label>
                        </div>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <input type="text" name="no_telp_ibu" id="no_telp_ibu" value="{{ old('no_telp_ibu') }}" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, '');" class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 placeholder-transparent" placeholder="628..." required>
                            <label for="no_telp_ibu" class="absolute left-12 top-4 text-slate-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:top-4 peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded">No Tlp Ibu (6281234...)</label>
                        </div>

                        <!-- BARIS 1: PEKERJAAN AYAH -->
                        <!-- <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <input type="text" name="pekerjaan_ibu" id="pekerjaan_ibu" value="{{ old('pekerjaan_ibu') }}" class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 placeholder-transparent" placeholder="pekerjaan_ibu" required>
                            <label for="pekerjaan_ibu" class="absolute left-12 top-4 text-slate-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:top-4 peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded">Pekerjaan Ibu</label>
                        </div> -->
                    </div>
                </div>

                <!-- Dokumen Wajib (Button Seragam Indigo) -->
                <!-- <div class="bg-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] ring-1 ring-slate-200 rounded-2xl overflow-hidden">
                    <div class="bg-slate-50 px-8 py-5 border-b border-slate-100">
                        <h2 class="text-lg font-bold text-slate-800">Unggah Dokumen</h2>
                    </div>
                    <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Kartu Keluarga (Wajib)</label>
                            <input type="file" name="file_kk" class="file-upload-input">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Kartu Siswa (Jika Ada)</label>
                            <input type="file" name="file_ktp_kts" class="file-upload-input">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Akta Kelahiran (Wajib)</label>
                            <input type="file" name="file_akta" class="file-upload-input" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2 italic text-slate-400">Ijazah (Jika Ada)</label>
                            <input type="file" name="file_ijazah" class="file-upload-input opacity-70">
                        </div>
                    </div>
                </div> -->

                <!-- Dokumen Pindahan (Hanya Muncul Jika Dipilih) -->
                <!-- <div id="pindahan-only" class="hidden">
                    <div class="bg-amber-50 shadow-lg ring-1 ring-amber-200 rounded-2xl overflow-hidden border-l-8 border-amber-500 p-8">
                        <h2 class="text-lg font-bold text-amber-900 mb-6 border-b border-amber-200 pb-2 uppercase tracking-wider text-sm">Persyaratan Tambahan Pindahan</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-amber-900 mb-2">Surat Permohonan Pindah</label>
                                <input type="file" name="file_surat_permohonan_pindah" class="file-upload-input !border-amber-300">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-amber-900 mb-2">Surat Mutasi Asal</label>
                                <input type="file" name="file_surat_mutasi" class="file-upload-input !border-amber-300">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-bold text-amber-900 mb-2">Scan Rapor Lengkap</label>
                                <input type="file" name="file_rapor" class="file-upload-input !border-amber-300">
                            </div>
                        </div>
                    </div>
                </div> -->

                <!-- KARTU KHUSUS PERSETUJUAN & KONTROL (BUTTONS) -->
                <div class="bg-white shadow-lg rounded-xl p-6 mt-8">

                    <!-- Checkbox Persetujuan -->
                    <div class="mb-4">
                        <!-- BARIS 1: NAMA LENGKAP -->
                         <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                                </div>
                                <input type="text" name="pakai_referral_siapa" id="pakai_referral_siapa" value="{{ old('pakai_referral_siapa') }}" class="peer w-full pl-12 pr-4 py-4 bg-slate-50/50 border-2 border-slate-100 rounded-xl outline-none transition-all focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 placeholder-transparent" placeholder="Nama Lengkap">
                                <label for="pakai_referral_siapa" class="absolute left-12 top-4 text-slate-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:top-4 peer-focus:-top-3.5 peer-focus:left-4 peer-focus:text-sm peer-focus:text-indigo-600 peer-focus:font-bold bg-white px-2 rounded">Kode Referal</label>
                            </div>
                        </div>
                        <label class="flex items-center space-x-3">
                            <input type="checkbox" id="agreement_checkbox" 
                                onchange="toggleSubmitButton()"
                                class="form-checkbox h-5 w-5 text-indigo-600 rounded-md">
                            <span class="text-gray-700">
                                Saya setuju dengan seluruh Peraturan, Kebijakan dan Ketentuan dari {{ $sekolah->nama_sekolah }}.
                            </span>
                        </label>
                    </div>

                    <!-- Container Tombol Reset dan Kirim -->
                    <div class="flex flex-col md:flex-row items-center justify-center gap-4 pt-4">
                        <!-- Tombol Reset -->
                        <button type="button" 
                            onclick="window.location.reload();" 
                            class="w-full md:w-auto px-10 py-4 bg-white text-slate-500 font-semibold rounded-2xl border-2 border-slate-200 hover:bg-slate-50 hover:text-slate-700 transition-all flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            Reset Form
                        </button>

                        <!-- Tombol Kirim (Dimulai dalam keadaan disabled) -->
                        <button type="submit" id="submit_button" disabled
                            class="w-full md:w-auto px-12 py-4 bg-indigo-400 text-white font-bold rounded-2xl shadow-xl shadow-indigo-200 transition-all transform flex items-center justify-center gap-2 cursor-not-allowed">
                            <span>Kirim Pendaftaran</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path>
                            </svg>
                        </button>
                    </div>
                    <!-- Akhir Container Tombol -->
                </div>
                <!-- AKHIR KARTU KHUSUS -->

            </div>
        </form>
    </div>
<!-- 1. LINK JQUERY YANG BENAR (Langsung ke file .js) -->
<script src="https://code.jquery.com"></script>

<script>
    // Script untuk Form Pendaftaran (Siswa Baru/Pindahan)
    function showForm(val) {
        const mainForm = document.getElementById('main-form-content');
        const pindahanOnly = document.getElementById('pindahan-only');
        
        if(!mainForm) return;

        mainForm.classList.remove('hidden');
        setTimeout(() => { mainForm.style.opacity = "1"; }, 50);

        if(val === 'Pindahan') {
            pindahanOnly.classList.remove('hidden');
        } else {
            pindahanOnly.classList.add('hidden');
        }

        setTimeout(() => {
            mainForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 200);
    }
</script>

    <script>
// 1. FUNGSI FLOATING LABEL
function handleFloatingLabel(el) {
    if (el && el.value !== "") {
        el.classList.add('has-value');
    } else if (el) {
        el.classList.remove('has-value');
    }
}

document.addEventListener('input', (e) => handleFloatingLabel(e.target));
document.addEventListener('focusout', (e) => handleFloatingLabel(e.target));

// 2. FUNGSI WILAYAH & KODE POS
document.addEventListener('change', function (event) {
    const el = event.target;
    const id = el.id;
    
    // Ambil option yang sedang dipilih
    const selectedOption = el.options[el.selectedIndex];
    // Ambil ID asli (angka) dari data-id untuk Fetch, jika tidak ada pakai value
    const fetchId = selectedOption ? (selectedOption.getAttribute('data-id') || el.value) : null;

    handleFloatingLabel(el);

    if (!['provinsi', 'kabupaten', 'kecamatan', 'kelurahan'].includes(id)) return;

    // PROVINSI -> KABUPATEN
    if (id === 'provinsi') {
        const kab = document.getElementById('kabupaten');
        resetDropdown(['kabupaten', 'kecamatan', 'kelurahan']);
        lockKodePos();
        if (fetchId) fetch('/get-cities/' + fetchId).then(res => res.json()).then(data => {
            kab.disabled = false;
            Object.entries(data).forEach(([code, name]) => {
                let opt = new Option(name, name); // Value diisi Nama
                opt.setAttribute('data-id', code); // Simpan ID di data-id
                kab.add(opt);
            });
        });
    }

    // KABUPATEN -> KECAMATAN
    if (id === 'kabupaten') {
        const kec = document.getElementById('kecamatan');
        resetDropdown(['kecamatan', 'kelurahan']);
        lockKodePos();
        if (fetchId) fetch('/get-districts/' + fetchId).then(res => res.json()).then(data => {
            kec.disabled = false;
            Object.entries(data).forEach(([code, name]) => {
                let opt = new Option(name, name);
                opt.setAttribute('data-id', code);
                kec.add(opt);
            });
        });
    }

    // KECAMATAN -> KELURAHAN
    if (id === 'kecamatan') {
        const kel = document.getElementById('kelurahan');
        resetDropdown(['kelurahan']);
        lockKodePos();
        if (fetchId) fetch('/get-villages/' + fetchId).then(res => res.json()).then(data => {
            kel.disabled = false;
            Object.entries(data).forEach(([code, name]) => {
                let opt = new Option(name, name);
                opt.setAttribute('data-id', code);
                kel.add(opt);
            });
        });
    }

    // KELURAHAN -> AKTIFKAN KODE POS
    if (id === 'kelurahan') {
        const kp = document.getElementById('kode_pos');
        if (kp && el.value !== "") {
            kp.removeAttribute('readonly');
            kp.classList.remove('bg-slate-50/50');
            kp.classList.add('bg-white');
            kp.focus();
        }
    }
});

function resetDropdown(ids) {
    ids.forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.innerHTML = '<option value="" hidden selected></option>';
            el.disabled = true;
            el.classList.remove('has-value');
        }
    });
}

function lockKodePos() {
    const kp = document.getElementById('kode_pos');
    if (kp) {
        kp.value = "";
        kp.setAttribute('readonly', true);
        kp.classList.add('bg-slate-50/50');
        kp.classList.remove('bg-white', 'has-value');
    }
}
</script>

<script>
    function openStatusModal() {
        const modal = document.getElementById('statusModal');
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden'; // Stop scrolling
        setTimeout(() => {
            document.getElementById('id_daftar_input').focus();
        }, 100);
    }

    function closeStatusModal() {
        const modal = document.getElementById('statusModal');
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto'; // Enable scrolling
    }

    // Tutup modal jika tekan tombol Esc
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeStatusModal();
    });
</script>

<!-- SCRIPT UNTUK UPDATE BIAYA OTOMATIS -->
<script>
    function updateBiaya() {
        const select = document.getElementById('jurusan_id');
        const display = document.getElementById('display_biaya');
        const selectedOption = select.options[select.selectedIndex];
        
        if (selectedOption.value) {
            const biaya = selectedOption.getAttribute('data-biaya');
            display.value = "Rp " + biaya;
        } else {
            display.value = "";
        }
    }
    // Jalankan saat halaman dimuat jika ada 'old value'
    window.onload = updateBiaya;
</script>

<!-- Script JavaScript untuk mengaktifkan/non-aktifkan tombol -->
<script>
    function toggleSubmitButton() {
        const checkbox = document.getElementById('agreement_checkbox');
        const submitButton = document.getElementById('submit_button');

        if (checkbox.checked) {
            submitButton.disabled = false;
            // Mengubah gaya CSS saat aktif
            submitButton.classList.remove('bg-indigo-400', 'cursor-not-allowed');
            submitButton.classList.add('bg-indigo-600', 'hover:bg-indigo-700', 'hover:-translate-y-1');
        } else {
            submitButton.disabled = true;
            // Mengembalikan gaya CSS ke non-aktif
            submitButton.classList.remove('bg-indigo-600', 'hover:bg-indigo-700', 'hover:-translate-y-1');
            submitButton.classList.add('bg-indigo-400', 'cursor-not-allowed');
        }
    }
</script>

<style>
/* CSS KRITIKAL: Menjamin label melayang dan teks terlihat */
.has-value ~ label,
input:focus ~ label,
select:focus ~ label,
input:not(:placeholder-shown) ~ label {
    top: -0.875rem !important;
    left: 1rem !important;
    font-size: 0.875rem !important;
    color: #4f46e5 !important;
    font-weight: 700 !important;
    background-color: white !important;
    padding: 0 0.5rem !important;
    z-index: 20 !important;
}
</style>
</body>
</html>