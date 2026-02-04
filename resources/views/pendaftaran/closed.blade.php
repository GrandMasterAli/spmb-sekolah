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
        </div>
        <div class="p-6 bg-red-50 border-2 border-red-200 rounded-2xl mb-8 text-center">
            <h1 class="text-2xl font-bold text-red-700">Mohon Maaf</h1>
            <p class="text-red-600">Pendaftaran untuk {{ $sekolah->nama_sekolah }} saat ini Belum Dibuka/Sudah Ditutup.</p>
            <p class="text-red-500">Silakan kembali lagi nanti atau hubungi pihak sekolah.</p>
        </div>
    </div>
<!-- 1. LINK JQUERY YANG BENAR (Langsung ke file .js) -->
<script src="https://code.jquery.com"></script>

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
</body>
</html>