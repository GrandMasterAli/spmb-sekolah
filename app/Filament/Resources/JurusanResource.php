<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JurusanResource\Pages;
use App\Filament\Resources\JurusanResource\RelationManagers;
use App\Models\Jurusan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\RestoreAction;

class JurusanResource extends Resource
{
    protected static ?string $model = Jurusan::class;

    protected static ?string $navigationGroup = 'Pendaftaran';
    protected static ?int $navigationSort = 26;
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Jurusan';
    protected static ?string $pluralModelLabel = 'Jurusan';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_jurusan')->helperText('Jika Sekolah tidak memiliki Jurusan halaman ini bisa diabaikan atau jika ada biaya pendaftaran, Nama Jurusan bisa diisi bebas, contoh : Umum')
                    ->label('Nama Jurusan')
                    ->required()
                    ->placeholder('Contoh: Teknik Komputer dan Jaringan'),
                Forms\Components\TextInput::make('kode_jurusan')
                    ->label('Kode Jurusan')
                    ->required()
                    ->placeholder('Contoh: TKJ'),
                Forms\Components\TextInput::make('biaya_pendaftaran')
                    ->label('Biaya Pendaftaran')
                    ->numeric()
                    ->prefix('Rp')
                    ->placeholder('0')
                    ->required(),
                Forms\Components\Toggle::make('is_active')
                    ->label('Status Aktif')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('No')
                ->rowIndex(),
                Tables\Columns\TextColumn::make('No')->rowIndex(),
                Tables\Columns\TextColumn::make('nama_jurusan')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('kode_jurusan')->badge(),
                Tables\Columns\TextColumn::make('biaya_pendaftaran')
                    ->label('Biaya Daftar')
                    ->money('IDR', locale: 'id') // Format Rp 100.000
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')->label('Status')->boolean(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                // Tombol Delete (Otomatis jadi Soft Delete karena Model pakai trait SoftDeletes)
                DeleteAction::make(),
                RestoreAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListJurusans::route('/'),
            'create' => Pages\CreateJurusan::route('/create'),
            'edit' => Pages\EditJurusan::route('/{record}/edit'),
        ];
    }
}
