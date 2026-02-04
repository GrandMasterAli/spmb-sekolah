<div class="px-4 py-3">
    <p class="text-md font-bold tracking-tight text-gray-950 dark:text-white">
        {{ $recordTitle ?? 'Pendaftaran' }}
    </p>
</div>

<style>
    /* 1. Sembunyikan info "Showing" bawaan */
    .fi-ta-pagination-records-info {
        display: none !important;
    }

    /* 2. Styling Total di Kiri Bawah */
    .fi-ta-pagination::before {
        @php
            $livewire = isset($this) ? $this : null;
            $total = 0;
            $filterValues = [];

            if ($livewire && method_exists($livewire, 'getTableRecords')) {
                // Ambil total records yang sudah terfilter
                $total = $livewire->getTableRecords()->count();
                
                // Ambil filter yang sedang aktif
                $activeFilters = $livewire->tableFilters ?? [];
                
                foreach ($activeFilters as $filterName => $filterContent) {
                    // Ambil value dari filter (biasanya ada di kunci 'value' atau nama filternya sendiri)
                    $value = $filterContent['value'] ?? $filterContent[$filterName] ?? null;
                    
                    // Hanya masukkan jika nilai tidak kosong, bukan 'all', dan bukan angka ID (seperti ID Jurusan)
                    if ($value && $value !== 'all' && !is_numeric($value)) {
                        $filterValues[] = $value;
                    }
                }
            } else {
                $total = \App\Models\Spmb::count();
            }

            // Gabungkan nilai filter dengan koma, contoh: (Menunggu Pembayaran, Gelombang 1)
            $filterString = count($filterValues) > 0 ? ' (' . implode(', ', $filterValues) . ')' : '';
        @endphp
        
        content: "Total {{ $total }} Pendaftar{{ $filterString }}";
        display: block;
        font-size: 0.875rem !important;
        font-weight: 800 !important;
        color: #111827 !important;
        padding-left: 1rem;
    }

    .fi-ta-pagination {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
    }
</style>