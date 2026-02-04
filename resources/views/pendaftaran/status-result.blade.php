<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pendaftaran | {{ $siswa->nama_lengkap }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-pattern {
            background-color: #f8fafc;
            background-image: radial-gradient(#4f46e5 0.5px, transparent 0.5px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="bg-pattern min-h-screen flex items-center justify-center p-4 sm:p-6">

    <div class="max-w-xl w-full">
        <div class="bg-white rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.05)] border border-slate-100 overflow-hidden transform transition-all">
            
            <div class="bg-indigo-600 px-8 py-3 flex justify-between items-center">
                <span class="text-white text-xs font-medium uppercase tracking-[0.2em]">Status Digital</span>
                <span class="text-indigo-200 text-[10px] font-bold uppercase tracking-widest">{{ $siswa->tahunAjaran->tahun_ajaran ?? '-' }}</span>
            </div>

            <div class="relative p-8 text-center border-b border-slate-50 bg-gradient-to-b from-slate-50/30 to-white">
                <div class="flex flex-col items-center gap-1 mb-4">
                    <h2 class="font-bold uppercase tracking-widest">
                        {{ $sekolah->nama_sekolah ?? 'SMA NEGERI 97 JAKARTA' }}
                    </h2>
                    <p>
                        Tahun Ajaran: {{ $siswa->tahunAjaran->tahun_ajaran ?? '-' }}<br>
                        Gelombang: {{ $siswa->gelombang->nama_gelombang ?? '-' }}
                    </p>
                </div>

                <h1 class="text-2xl font-black text-slate-900 leading-tight mb-1">{{ strtoupper($siswa->nama_lengkap) }}</h1>
                <p class="text-indigo-600 font-mono font-bold text-lg tracking-widest">{{ $siswa->jurusan->nama_jurusan ?? 'Tanpa Jurusan' }}<br>{{ $siswa->id_daftar }}</p>
                
                @if(strtolower(trim($siswa->status_pendaftaran)) === 'diterima')
                <div class="mt-4 inline-flex items-center gap-2 px-6 py-2 rounded-2xl bg-green-500 text-white text-xs font-bold shadow-lg shadow-green-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    SELAMAT! ANDA DITERIMA
                </div>
                @endif
            </div>

            <div class="p-8 sm:p-12">
                @php
                    $dbStatus = strtolower(trim($siswa->status_pendaftaran));
                    $stages = [
                        ['id' => 'menunggu pembayaran', 'label' => 'Menunggu Pembayaran', 'text' => 'Sedang berlangsung'],
                        ['id' => 'antrian verifikasi', 'label' => 'Antrian Verifikasi', 'text' => 'Sedang Dalam Antrian'],
                        ['id' => 'verifikasi', 'label' => 'Verifikasi Data', 'text' => 'Data Sedang Diverifikasi'],
                        ['id' => 'daftar ulang', 'label' => 'Daftar Ulang', 'text' => 'Silakan Melakukan Daftar Ulang'],
                        ['id' => 'diterima', 'label' => 'Selesai / Diterima', 'text' => 'Pendaftaran Selesai']
                    ];

                    $currentIndex = 0;
                    foreach($stages as $index => $s) {
                        // Gunakan perbandingan sama persis (==) agar 'antrian verifikasi' tidak dianggap 'verifikasi'
                        if($dbStatus == $s['id']) { 
                            $currentIndex = $index; 
                            break; // Hentikan loop jika sudah ketemu yang pas
                        }
                    }
                    
                    $isDitolak = ($dbStatus == 'ditolak');
                    $isDiterimaFinal = ($dbStatus == 'diterima');
                @endphp

                @if($isDitolak)
                    <div class="text-center py-6">
                        <div class="w-20 h-20 bg-red-50 text-red-500 rounded-3xl flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h2 class="text-xl font-bold text-slate-900">Pendaftaran Ditolak</h2>
                        <p class="text-slate-500 mt-2 text-sm leading-relaxed text-center">Mohon maaf, pendaftaran Anda belum dapat kami setujui.</p>
                    </div>
                @else
                    <div class="space-y-10 relative">
                        @foreach($stages as $index => $stage)
                            @php
                                $isCompleted = $isDiterimaFinal || ($index < $currentIndex);
                                $isActive = !$isDiterimaFinal && ($index == $currentIndex);
                                $isLocked = !$isDiterimaFinal && ($index > $currentIndex);
                            @endphp
                            <div class="flex items-start gap-6 relative">
                                @if(!$loop->last)
                                    <div class="absolute left-5 top-10 w-0.5 h-10 {{ $isCompleted ? 'bg-green-500' : 'bg-slate-100' }}"></div>
                                @endif
                                <div class="relative shrink-0">
                                    @if($isActive)
                                        <span class="absolute inline-flex h-10 w-10 rounded-full bg-indigo-400 opacity-75 animate-ping"></span>
                                    @endif
                                    <div class="relative w-10 h-10 rounded-full flex items-center justify-center z-10 transition-all duration-700
                                        {{ $isCompleted ? 'bg-green-500 text-white shadow-lg' : '' }}
                                        {{ $isActive ? 'bg-indigo-600 text-white shadow-xl ring-4 ring-indigo-50' : '' }}
                                        {{ $isLocked ? 'bg-slate-100 text-slate-400' : '' }}">
                                        @if($isCompleted)
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                        @elseif($isActive)
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                        @else
                                            <span class="text-sm font-bold">{{ $loop->iteration }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex-1 pt-1">
                                    <h4 class="text-lg font-black tracking-tight leading-none {{ $isCompleted ? 'text-slate-900' : ($isActive ? 'text-indigo-600' : 'text-slate-300') }}">{{ $stage['label'] }}</h4>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.1em] mt-2 {{ $isCompleted ? 'text-green-500' : ($isActive ? 'text-indigo-400' : 'text-slate-400') }}">
                                        @if($isCompleted) ✓ Tahap Selesai @elseif($isActive) ● {{ $stage['text'] }} @else ○ Menunggu Antrean @endif
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="p-8 bg-slate-50 border-t border-slate-100 flex flex-col gap-3">
                <a href="{{ route('pendaftaran.index', $siswa->sekolah->slug ?? $slug) }}" class="w-full block py-4 bg-white border-2 border-slate-200 text-slate-600 text-center font-bold rounded-2xl hover:bg-slate-50 transition-all flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12a9 9 0 1118 0 9 9 0 01-18 0z"></path></svg>
                    Kembali ke Form Pendaftaran
                </a>
                <p class="text-center text-[9px] text-slate-400 uppercase tracking-widest font-semibold">Update Terakhir: {{ $siswa->updated_at->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>
        </div>
    </div>

</body>
</html>