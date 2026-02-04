<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReferralReportResource\Pages;
use App\Filament\Resources\ReferralReportResource\RelationManagers;
use App\Models\ReferralReport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ReferralReportResource extends Resource
{
    protected static ?string $model = \App\Models\Spmb::class;
    protected static ?string $navigationGroup = 'Pendaftaran';
    protected static ?int $navigationSort = 29;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Kode Referral';
    protected static ?string $modelLabel = 'Kode Referral';

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
{
    return parent::getEloquentQuery()
        ->where('status_pendaftaran', 'Diterima')
        ->whereNotNull('pakai_referral_siapa')
        ->where('nominal_bonus', '>', 0); // Mengunci data yang sudah berbonus
}

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('No')
                ->rowIndex(),

            Tables\Columns\TextColumn::make('tahunAjaran.tahun_ajaran')
                ->label('TA')
                ->sortable(),

            Tables\Columns\TextColumn::make('gelombang.nama_gelombang')
                ->label('Gel')
                ->sortable(),

            Tables\Columns\TextColumn::make('jalurPendaftaran.nama_jalur')
                ->label('Jalur')
                ->sortable(),

            // Data Pemilik (Siswa yang membawa)
            Tables\Columns\TextColumn::make('pemilikReferral.nama_lengkap')
                ->label('Pemilik Referral')
                ->description(fn ($record) => "Kode: {$record->pakai_referral_siapa}")
                ->searchable(),

            // Data Pengguna (Siswa yang mendaftar)
            Tables\Columns\TextColumn::make('nama_lengkap')
                ->label('Nama Pendaftar')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('jurusan.nama_jurusan')
                ->label('Jurusan')
                ->sortable(),

            Tables\Columns\TextColumn::make('status_pendaftaran')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'Menunggu Pembayaran' => 'danger',
                    'Antrian Verifikasi' => 'gray',
                    'Verifikasi' => 'warning',
                    'Daftar Ulang' => 'info',
                    'Diterima' => 'success',
                    'Ditolak' => 'danger',
                    default => 'gray',
                }),

            // LOGIKA BONUS BARU (Database Murni, Bukan JSON lagi)
            Tables\Columns\TextColumn::make('nominal_bonus')
    ->label('Bonus')
    ->money('IDR'),
        ])
        ->filters([
            // Filter Nama Lengkap
            Tables\Filters\Filter::make('nama_lengkap')
                ->form([
                    Forms\Components\TextInput::make('nama_lengkap')
                        ->label('Nama Pendaftar'),
                ])
                ->query(fn (Builder $query, array $data) => $query->when($data['nama_lengkap'], fn ($q, $name) => $q->where('nama_lengkap', 'like', "%{$name}%"))),

            // Filter Kode Referral
            Tables\Filters\Filter::make('pakai_referral_siapa')
                ->form([
                    Forms\Components\TextInput::make('pakai_referral_siapa')
                        ->label('Kode Referral'),
                ])
                ->query(fn (Builder $query, array $data) => $query->when($data['pakai_referral_siapa'], fn ($q, $kode) => $q->where('pakai_referral_siapa', 'like', "%{$kode}%"))),

            Tables\Filters\SelectFilter::make('tahun_ajaran_id')
                ->label('Tahun Ajaran')
                ->relationship('tahunAjaran', 'tahun_ajaran'),

            Tables\Filters\SelectFilter::make('gelombang_id')
                ->label('Gelombang')
                ->relationship('gelombang', 'nama_gelombang'),

            // Tambahkan Filter Jalur agar lengkap
            Tables\Filters\SelectFilter::make('jalur_pendaftaran_id')
                ->label('Jalur Pendaftaran')
                ->relationship('jalurPendaftaran', 'nama_jalur'),
        ])
        ->filtersFormColumns(3);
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
            'index' => Pages\ListReferralReports::route('/'),
            // 'create' => Pages\CreateReferralReport::route('/create'),
            // 'edit' => Pages\EditReferralReport::route('/{record}/edit'),
        ];
    }
}
