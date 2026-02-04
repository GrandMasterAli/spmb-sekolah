<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex flex-col items-center justify-center py-2 text-center">
            <div class="mb-3">
                <h2 class="text-md font-bold text-gray-950 dark:text-white">
                    Link Pendaftaran Siswa Baru
                </h2>
                <p class="text-xs text-gray-500">
                    Klik tombol untuk menyalin link pendaftaran sekolah
                </p>
            </div>
            
            <x-filament::button 
                size="md"
                color="success" 
                icon="heroicon-m-clipboard-document-check"
                onclick="
                    const url = '{{ url('/daftar/' . filament()->getTenant()->slug) }}';
                    window.navigator.clipboard.writeText(url);
                    
                    new FilamentNotification()
                        .title('Berhasil Disalin')
                        .body('Link pendaftaran siap dibagikan')
                        .success()
                        .send();
                ">
                Salin Link Pendaftaran
            </x-filament::button>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>