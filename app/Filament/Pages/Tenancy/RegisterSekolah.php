<?php

namespace App\Filament\Pages\Tenancy;

use App\Models\Sekolah;
use App\Models\Role;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Tenancy\RegisterTenant;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class RegisterSekolah extends RegisterTenant
{
    public static function getLabel(): string
    {
        return 'Daftarkan Sekolah';
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('nama_sekolah')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                TextInput::make('slug')->required()->unique('sekolahs', 'slug'),
            ]);
    }

    protected function handleRegistration(array $data): Sekolah
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($data) {
            $sekolah = Sekolah::create($data);
            $user = auth()->user();

            $user->sekolahs()->attach($sekolah);

            // Buat role unik untuk sekolah ini
            $role = \App\Models\Role::firstOrCreate([
                'name' => 'admin_sekolah',
                'sekolah_id' => $sekolah->id,
                'guard_name' => 'web'
            ]);

            // Ambil semua permission yang ada
            $allPermissions = \Spatie\Permission\Models\Permission::all();
            $role->syncPermissions($allPermissions);

            // Pasangkan role ke user
            $user->assignRole($role);

            // PAKSA bersihkan cache permission Spatie agar user pertama tidak kehilangan akses
            app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

            return $sekolah;
        });
    }
}