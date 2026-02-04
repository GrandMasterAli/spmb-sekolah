<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KelasKursiResource\Pages;
use App\Models\KelasKursi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KelasKursiResource extends Resource
{
    protected static ?string $tenantOwnershipRelationshipName = 'sekolah';
    protected static ?string $model = KelasKursi::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Pendaftaran'; // Opsional
    protected static ?int $navigationSort = 27;
    protected static ?string $tenantRelationshipName = 'kelasKursis';
    protected static ?string $navigationLabel = 'Kelas & Kursi';
    protected static ?string $pluralModelLabel = 'Kelas & Kursi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Setting Kelas & Kuota')
                    ->schema([
                        Forms\Components\TextInput::make('nama_kelas')
                            ->required()
                            ->placeholder('Contoh: 1A'),
                        Forms\Components\Select::make('jurusan_id')
                            ->relationship('jurusan', 'nama_jurusan')
                            ->required()
                            ->native(false),
                        Forms\Components\Select::make('tahun_ajaran_id')
                            ->relationship('tahunAjaran', 'tahun_ajaran')
                            ->required()
                            ->native(false),
                        Forms\Components\Select::make('gelombang_id')
                            ->relationship('gelombang', 'nama_gelombang')
                            ->required()
                            ->native(false),
                        Forms\Components\TextInput::make('jumlah_kursi')
                            ->label('Total Kuota Kursi')
                            ->numeric()
                            ->minValue(1)
                            ->required(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('No')
                ->rowIndex(),
                Tables\Columns\TextColumn::make('nama_kelas')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('gelombang.nama_gelombang')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('tahunAjaran.tahun_ajaran')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('jurusan.nama_jurusan')
                    ->badge(),
                Tables\Columns\TextColumn::make('jumlah_kursi')
                    ->label('Kapasitas')
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('kursi_terisi')
                    ->label('Terisi')
                    ->badge()
                    ->color('danger')
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('kursi_kosong')
                    ->label('Tersedia')
                    ->badge()
                    ->color('success')
                    ->alignCenter(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('jurusan_id')
                    ->relationship('jurusan', 'nama_jurusan'),
                Tables\Filters\SelectFilter::make('tahun_ajaran_id')
                    ->relationship('tahunAjaran', 'tahun_ajaran'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKelasKursis::route('/'),
            'create' => Pages\CreateKelasKursi::route('/create'),
            'edit' => Pages\EditKelasKursi::route('/{record}/edit'),
        ];
    }
}