<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReferralSettingResource\Pages;
use App\Filament\Resources\ReferralSettingResource\RelationManagers;
use App\Models\ReferralSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ReferralSettingResource extends Resource
{
    protected static ?string $model = ReferralSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Pendaftaran';

    protected static ?int $navigationSort = 28;
    protected static ?string $navigationLabel = 'Setting Referal';
    protected static ?string $modelLabel = 'Setting Referal';
    protected static ?string $slug = 'Setting Referal';    
    protected static ?string $pluralModelLabel = 'Setting Referal';

    public static function form(Form $form): Form
{
    return $form->schema([
        Forms\Components\Select::make('tahun_ajaran_id')->relationship('tahunAjaran', 'tahun_ajaran')->required(),
        Forms\Components\Select::make('gelombang_id')->relationship('gelombang', 'nama_gelombang')->required(),
        Forms\Components\Select::make('jurusan_id')
    ->relationship('jurusan', 'nama_jurusan') // 'jurusan' harus sama dengan nama function di model
    ->required(),
        Forms\Components\Select::make('jalur_pendaftaran_id')
    ->relationship('jalurPendaftaran', 'nama_jalur') // 'jalurPendaftaran' harus sama dengan nama function di model
    ->required(),
        Forms\Components\TextInput::make('nominal_per_siswa')->numeric()->prefix('Rp')->required(),
        Forms\Components\TextInput::make('maksimal_pendapatan')->numeric()->prefix('Rp')->required(),
        Forms\Components\Toggle::make('is_active')->default(true),
    ]);
}

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tahunAjaran.tahun_ajaran')->label('TA'),
        Tables\Columns\TextColumn::make('gelombang.nama_gelombang')->label('Gelombang'),
        Tables\Columns\TextColumn::make('jurusan.nama_jurusan')->label('Jurusan'),
        Tables\Columns\TextColumn::make('jalurPendaftaran.nama_jalur')->label('Jalur'),
        Tables\Columns\TextColumn::make('nominal_per_siswa')->money('IDR')->label('Bonus'),
        Tables\Columns\IconColumn::make('is_active')->boolean()
            ])
            ->actions([
                Tables\Actions\EditAction::make(),   // Tombol Edit
                Tables\Actions\DeleteAction::make(), // Tombol Hapus
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReferralSettings::route('/'),
            'create' => Pages\CreateReferralSetting::route('/create'),
            'edit' => Pages\EditReferralSetting::route('/{record}/edit'),
        ];
    }
}
