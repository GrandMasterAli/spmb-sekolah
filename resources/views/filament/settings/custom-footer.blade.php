<div class="p-4 mt-4 bg-white border border-gray-200 rounded-xl shadow-sm dark:bg-gray-900 dark:border-white/10">
    <div class="space-y-3">
        @foreach($results as $item)
            <div class="flex items-center gap-x-3">
                <div class="p-1 rounded-full bg-gray-100 dark:bg-gray-800">
                    <svg class="w-4 h-4 text-gray-400" xmlns="http://www.w3.org" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                    </svg>
                </div>
                <p class="text-sm font-medium" style="{{ $item['warna'] }}">
                    {{ $item['pesan'] }}
                </p>
            </div>
        @endforeach
        <p class="text-xs text-gray-500 dark:text-gray-400 pt-2 border-t border-gray-100 dark:border-white/5">
            Data otomatis diperbarui berdasarkan total Pendaftar berstatus <b>Diterima</b>.
        </p>
    </div>
</div>