<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StatusPpdbResource\Pages;
use App\Filament\Resources\StatusPpdbResource\RelationManagers;
use App\Models\StatusPpdb;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use App\Models\TahunAjaran;
use App\Models\Gelombang;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Forms\Components\DateTimePicker;
use Carbon\Carbon;
use Filament\Forms\Components\CheckboxList;

class StatusPpdbResource extends Resource
{
    protected static ?string $model = StatusPpdb::class;

    protected static ?string $navigationIcon = 'heroicon-o-cursor-arrow-ripple';

    protected static ?string $navigationGroup = 'Pendaftaran';
    protected static ?int $navigationSort = 28;
    protected static ?string $navigationLabel = 'Setting PPDB';
    protected static ?string $modelLabel = 'Setting PPDB';
    protected static ?string $slug = 'Setting ppdb';    
    protected static ?string $pluralModelLabel = 'Setting PPDB';   

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Baris pertama untuk Tahun Ajaran dan Gelombang (tetap penuh/2 kolom)
            Select::make('tahun_ajaran_id')
                ->relationship('tahunAjaran', 'tahun_ajaran')
                ->required(),

            Select::make('gelombang_id')
                ->relationship('gelombang', 'nama_gelombang')
                ->required(),
            Forms\Components\CheckboxList::make('jurusans')
                ->label('Pilih Jurusan yang Dibuka')
                // Tambahkan fungsi query di dalam relationship
                ->relationship(
                    name: 'jurusans', 
                    titleAttribute: 'nama_jurusan',
                    modifyQueryUsing: fn ($query) => $query->where('is_active', true)
                )
                ->searchable()
                ->bulkToggleable()
                ->required()
                ->columns(2)
                ->gridDirection('row'),

            // Baris kedua: Tgl Buka, Tgl Tutup, dan Toggle sejajar (Grid 3)
            Forms\Components\Grid::make(3) 
                ->schema([
                    Toggle::make('is_bukapendaftaran')
                        ->label('Status Pendaftaran')
                        ->helperText('Hanya satu pendaftaran yang bisa aktif. Mengaktifkan ini akan otomatis Menonaktifkan pendaftaran Aktif lainnya.')
                        ->onColor('success')
                        ->offColor('danger')
                        // Jika ingin ada ikon penanda:
                        ->onIcon('heroicon-m-check')
                        ->offIcon('heroicon-m-x-mark')
                        ->inline(false)
                        // Mengatur padding atas agar sejajar dengan input tanggal yang punya label tinggi
                        ->extraAttributes(['class' => 'mt-8']), 
                        
                    DateTimePicker::make('tgl_buka')
                        ->locale('id')
                        ->label('Tanggal Buka')
                        ->required()
                        ->native(false),

                    DateTimePicker::make('tgl_tutup')
                        ->locale('id')
                        ->label('Tanggal Tutup')
                        ->required()
                        ->native(false)
                        ->after('tgl_buka'),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('No')
                ->rowIndex(),
                // Menampilkan Nama Tahun Ajaran melalui relasi
                TextColumn::make('tahunAjaran.tahun_ajaran')
                    ->label('Tahun Ajaran')
                    ->sortable()
                    ->searchable(),

                // Menampilkan Nama Gelombang melalui relasi
                TextColumn::make('gelombang.nama_gelombang')
                    ->label('Gelombang')
                    ->badge()
                    ->sortable(),

                // Menampilkan Status Buka/Tutup dengan Ikon
                IconColumn::make('is_bukapendaftaran')
                    ->label('Status Pendaftaran')
                    ->boolean() // Otomatis hijau jika true, merah jika false
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle'),

                TextColumn::make('updated_at')
                    ->label('Terakhir Diubah')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('tgl_buka')
                ->label('Dibuka Pada')
                ->dateTime('d M Y H:i')
                ->sortable()
                ->description(function (StatusPpdb $record): string {
                    if (!$record->tgl_buka) return '';
                    
                    return now()->lt($record->tgl_buka) 
                        ? 'Belum Dimulai' 
                        : 'Sudah Dimulai';
                })
                ->color(fn ($record) => now()->lt($record->tgl_buka) ? 'warning' : 'success'),

                TextColumn::make('tgl_tutup')
                    ->label('Berakhir Pada')
                    ->dateTime('d M Y H:i')
                    ->description(function (StatusPpdb $record): string {
                        // Cek jika tgl_tutup kosong (null)
                        if (! $record->tgl_tutup) {
                            return 'Tanggal belum diatur';
                        }

                        // Cek apakah waktu sekarang sudah melewati tgl_tutup
                        return Carbon::now()->gt($record->tgl_tutup) 
                            ? 'Sudah Berakhir' 
                            : 'Masih Berjalan';
                    })
                    ->color(function (StatusPpdb $record): string {
                        if (! $record->tgl_tutup) {
                            return 'gray';
                        }

                        return Carbon::now()->gt($record->tgl_tutup) 
                            ? 'danger' 
                            : 'success';
                    }),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListStatusPpdbs::route('/'),
            'create' => Pages\CreateStatusPpdb::route('/create'),
            'edit' => Pages\EditStatusPpdb::route('/{record}/edit'),
        ];
    }
}
