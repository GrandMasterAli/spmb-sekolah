<?php

namespace App\Livewire;

use App\Models\Spmb;
use App\Filament\Resources\SpmbResource;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Livewire\Component;

class PendaftaranPublik extends Component implements HasForms
{
    use InteractsWithForms;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        // Memanggil schema form dari SpmbResource agar tampilan identik
        return SpmbResource::form($form)
            ->statePath('data')
            ->model(Spmb::class);
    }

    public function render()
    {
        return view('livewire.pendaftaran-publik');
    }

    public function create()
    {
        // Mengambil data dari form yang sudah divalidasi otomatis oleh Filament
        $data = $this->form->getState();

        // Jalankan logika simpan (Tambahkan ID Daftar, dll di sini)
        \App\Models\Spmb::create($data);

        // Kirim notifikasi sukses
        \Filament\Notifications\Notification::make()
            ->title('Pendaftaran Berhasil Dikirim!')
            ->success()
            ->send();

        return redirect()->to('/success'); // Redirect ke halaman sukses
    }
}