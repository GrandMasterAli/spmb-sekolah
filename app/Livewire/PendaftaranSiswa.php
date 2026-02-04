<?php

namespace App\Livewire;

use App\Filament\Resources\SpmbResource;
use App\Models\Spmb;
use App\Models\Sekolah;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Livewire\Component;
use Filament\Notifications\Notification;

class PendaftaranSiswa extends Component implements HasForms
{
    use InteractsWithForms;

    public ?array $data = [];
    public $slug;

    public function mount($slug)
    {
        $this->slug = $slug;
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        // MEMANGGIL TAMPILAN (SCHEMA) DARI RESOURCE EDIT
        return SpmbResource::form($form)
            ->statePath('data')
            ->model(Spmb::class);
    }

    public function create()
    {
        $data = $this->form->getState();
        
        // Tambahkan logika simpan Anda (Generate ID, dsb)
        $sekolah = Sekolah::where('slug', $this->slug)->first();
        $data['sekolah_id'] = $sekolah->id;
        
        Spmb::create($data);

        Notification::make()->title('Pendaftaran Berhasil!')->success()->send();
        
        return redirect()->to('/success');
    }

    public function render()
    {
        return view('livewire.pendaftaran-siswa')
            ->layout('layouts.app'); // Gunakan layout kosong yang memuat CSS Filament
    }
}