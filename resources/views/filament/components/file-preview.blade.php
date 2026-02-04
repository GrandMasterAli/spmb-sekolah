<div class="fi-in-entry-wrp">
    <!-- Label dibuat kecil dan bold -->
    <dt class="fi-in-entry-wrp-label mb-2">
        <span class="text-[11px] font-extrabold uppercase tracking-wider text-gray-500">
            {{ $getLabel() }}
        </span>
    </dt>
    
    @php
        $state = $getState();
        $isPdf = str_ends_with(strtolower($state), '.pdf');
        $url = $state ? asset('storage/' . $state) : null;
    @endphp

    <div class="mt-1">
        @if($state)
            @if($isPdf)
                <!-- Thumbnail PDF Kotak -->
                <a href="{{ $url }}" target="_blank" 
                   class="flex flex-col items-center justify-center h-32 w-32 bg-red-50 border-2 border-red-100 rounded-lg hover:bg-red-100 transition group shadow-sm">
                    <svg class="w-8 h-8 text-red-500 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span class="text-[10px] font-black text-red-700 uppercase">Buka PDF</span>
                </a>
            @else
                <!-- Thumbnail Gambar Kotak (Dipaksa ukurannya sama) -->
                <a href="{{ $url }}" target="_blank" 
                   class="block group relative overflow-hidden rounded-lg border-2 border-slate-100 shadow-sm h-32 w-32 bg-white">
                    <img src="{{ $url }}" 
                         class="h-32 w-32 object-fill transition duration-300 group-hover:scale-110 cursor-zoom-in">
                    
                    <!-- Overlay Keterangan -->
                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300">
                        <span class="text-white text-[10px] font-bold px-2 py-1 bg-black/20 backdrop-blur-sm rounded">
                            LIHAT
                        </span>
                    </div>
                </a>
            @endif
        @else
            <!-- Placeholder Jika Kosong -->
            <div class="h-32 w-32 flex items-center justify-center bg-slate-50 border-2 border-dotted border-slate-200 rounded-lg">
                <span class="text-slate-400 italic text-[10px]">Kosong</span>
            </div>
        @endif
    </div>
</div>