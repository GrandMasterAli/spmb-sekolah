<?php

namespace App\Filament\Resources\SekolahResource\Pages;

use App\Filament\Resources\SekolahResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Facades\Filament;

class EditSekolah extends EditRecord
{
    protected static string $resource = SekolahResource::class;

    /**
     * Fungsi mount dijalankan saat halaman diakses.
     * Kita paksa mengambil ID tenant (sekolah) yang sedang aktif.
     */
    public function mount(int | string $record = null): void
    {
        // Ambil ID sekolah yang sedang aktif dari sistem Tenancy
        $tenantId = Filament::getTenant()->id;

        // Jalankan mount menggunakan ID sekolah tersebut
        parent::mount($tenantId);
    }

    /**
     * Menghilangkan tombol Delete di pojok kanan atas agar user tidak menghapus sekolahnya sendiri.
     */
    protected function getHeaderActions(): array
    {
        return [];
    }

    /**
     * Mengatur agar setelah save, tetap berada di halaman ini.
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    public function getBreadcrumbs(): array
    {
        return [];
    }

    // 1. Mengubah Judul Utama di Tengah Halaman
    public function getHeading(): string
    {
        return 'Setting Sekolah';
    }

    // 2. Mengubah Judul pada Tab Browser (Title Tag)
    public function getTitle(): string
    {
        return 'Setting Sekolah';
    }
}