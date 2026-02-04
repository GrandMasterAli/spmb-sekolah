<?php

namespace App\Filament\Siswa\Resources\BiodataSiswaResource\Pages;

use App\Filament\Siswa\Resources\BiodataSiswaResource;
use Filament\Resources\Pages\ViewRecord;

class ViewBiodataSiswa extends ViewRecord
{
    protected static string $resource = BiodataSiswaResource::class;

    // Paksa agar selalu mengambil record milik siswa yang login
    public function mount($record = null): void
    {
        // Ambil ID dari tabel spmbs yang kolom id-nya sesuai dengan id_siswa di users
        $record = \App\Models\Spmb::where('id', auth()->user()->id_siswa)->firstOrFail()->id;

        parent::mount($record);
    }
}