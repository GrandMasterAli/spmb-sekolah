<?php

namespace App\Filament\Resources\SpmbResource\Pages;

use App\Filament\Resources\SpmbResource;
use App\Models\KelasKursi;
use App\Models\Spmb;
use App\Models\Jurusan;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\View\View;

class ListSpmbs extends ListRecords
{
    protected static string $resource = SpmbResource::class;

    // INI KUNCINYA: Memaksa footer refresh saat filter tabel berubah
    protected $listeners = [
        'tableFiltersUpdated' => '$refresh',
    ];

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }

    public function getFooter(): ?\Illuminate\Contracts\View\View
{
    $sekolahId = filament()->getTenant()->id;
    $dataKursi = \App\Models\KelasKursi::where('sekolah_id', $sekolahId)->with('jurusan')->get()->groupBy('jurusan_id');

    $results = [];
    foreach ($dataKursi as $jurusanId => $daftarKelas) {
        $namaJurusan = $daftarKelas->first()->jurusan?->nama_jurusan ?? 'Tanpa Nama';
        $totalKursi = $daftarKelas->sum('jumlah_kursi');
        $totalDiterima = \App\Models\Spmb::where('sekolah_id', $sekolahId)
            ->where('jurusan_id', $jurusanId)
            ->where('status_pendaftaran', 'Diterima')
            ->count();

        $sisa = $totalKursi - $totalDiterima;

        if ($totalDiterima >= $totalKursi) {
            // MERAH: Penuh atau Overload
            $pesan = $totalDiterima > $totalKursi 
                ? "Kursi $namaJurusan OVERLOAD! (Kuota: $totalKursi, Terisi: $totalDiterima)"
                : "Kuota Jurusan $namaJurusan Penuh (Total $totalKursi).";
            $warna = "color: #dc2626; font-weight: bold;"; 
        } elseif ($sisa <= 5) {
            // KUNING: Sisa sedikit (<= 5)
            $pesan = "Jurusan $namaJurusan tersedia $sisa kursi lagi (Kapasitas: $totalKursi Kursi).";
            $warna = "color: #d97706; font-weight: bold;"; 
        } else {
            // HIJAU: Masih banyak (> 5)
            $pesan = "Jurusan $namaJurusan tersedia $sisa kursi lagi (Kapasitas: $totalKursi Kursi).";
            $warna = "color: #16a34a; font-weight: bold;"; 
        }

        $results[] = ['pesan' => $pesan, 'warna' => $warna];
    }

    return view('filament.settings.custom-footer', ['results' => $results]);
}
}