<?php

namespace App\Filament\Siswa\Resources;

use App\Filament\Siswa\Resources\BiodataSiswaResource\Pages;
use App\Filament\Siswa\Resources\BiodataSiswaResource\RelationManagers;
use App\Models\BiodataSiswa;
use App\Models\Spmb;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\ViewEntry;
use Filament\Support\Enums\FontWeight;
use Illuminate\Database\Eloquent\Model;
use Filament\Infolists\Components\Actions\Action;
use Filament\Notifications\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class BiodataSiswaResource extends Resource
{
    protected static ?string $model = Spmb::class;

    protected static ?string $navigationIcon = 'heroicon-o-user';
    protected static ?string $navigationLabel = 'Biodata';
    protected static ?string $modelLabel = 'Biodata';
    protected static ?string $pluralModelLabel = 'Biodata';

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        // Filter agar siswa hanya bisa melihat datanya sendiri berdasarkan user_id
        return parent::getEloquentQuery()->where('id', auth()->user()->id_siswa);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Grid::make(4)
                    ->schema([
                        Section::make('Data Akademik')
                        ->headerActions([
                            Action::make('batalkan_pendaftaran')
                                ->label('Batalkan Pendaftaran')
                                ->color('danger')
                                ->icon('heroicon-m-trash')
                                ->visible(fn ($record) => $record && $record->status_pendaftaran !== 'Diterima')
                                ->modalHeading('Konfirmasi Pembatalan')
                                ->modalDescription('Tindakan ini akan menghapus seluruh User Anda, jika ada pembayaran yang telah dibayarkan tidak dapat dikembalikan, tindakan ini bersifat PERMANEN, Apakah Anda yakin?')
                                // TAMBAHKAN FORM INPUT PASSWORD
                                ->form([
                                    Forms\Components\TextInput::make('password_konfirmasi')
                                        ->label('Password Anda')
                                        ->password()
                                        ->required()
                                        ->placeholder('Masukkan password login Anda'),
                                ])
                                ->action(function ($record, array $data) {
                                    $user = auth()->user();

                                    // 1. Validasi Password
                                    if (! \Illuminate\Support\Facades\Hash::check($data['password_konfirmasi'], $user->password)) {
                                        \Filament\Notifications\Notification::make()
                                            ->title('Password Salah!')
                                            ->danger()
                                            ->send();
                                        return;
                                    }

                                    // 2. MODIFIKASI DATA SPMB (NISN & Email) agar bisa digunakan lagi
                                    $suffix = '-deleted-' . now()->timestamp;
                                    $record->update([
                                        'nisn' => $record->nisn . $suffix,
                                        'email_aktif' => $record->email_aktif . $suffix,
                                    ]);

                                    // 2. SOFT DELETE SPMB (Data tetep ada di DB, kolom deleted_at terisi)
                                    // Pastikan di Model Spmb.php ada "use SoftDeletes"
                                    $record->delete(); 

                                    // 3. FORCE DELETE USER (Hapus permanen dari DB)
                                    // Logout dulu biar gak error session
                                    auth()->logout();
                                    
                                    // Pakai forceDelete() buat mastiin dia ilang beneran biarpun Model User ada SoftDeletes-nya
                                    $user->forceDelete(); 

                                    \Filament\Notifications\Notification::make()
                                        ->title('Pendaftaran diarsipkan, Akun dihapus permanen')
                                        ->success()
                                        ->send();

                                    return redirect()->to('/siswa/login');
                                })
                        ])
                        ->description(new \Illuminate\Support\HtmlString('
                            <span class="text-danger-600 dark:text-danger-400 font-medium">
                                Jika ada Data yang salah atau kurang, Hubungi Pihak Sekolah untuk perubahan.
                            </span>
                        '))
                        ->schema([
                            TextEntry::make('tahunAjaran.tahun_ajaran')
                                ->label('Tahun Ajaran')->weight(FontWeight::Bold),
                            TextEntry::make('gelombang.nama_gelombang')
                                ->label('Gelombang')->weight(FontWeight::Bold),
                            TextEntry::make('jurusan.nama_jurusan')
                                ->label('Jurusan')->weight(FontWeight::Bold),
                            \Filament\Infolists\Components\Grid::make(2) // Membagi area menjadi 2 kolom
                                ->schema([
                                    // Kolom 1: Status Badge
                                    \Filament\Infolists\Components\TextEntry::make('status_pendaftaran')
                                        ->label('Status Pendaftaran')
                                        ->badge()
                                        ->color(fn (string $state): string => match ($state) {
                                            'Menunggu Pembayaran' => 'danger',
                                            'Antrian Verifikasi' => 'gray',
                                            'Verifikasi' => 'warning',
                                            'Daftar Ulang' => 'info',
                                            'Diterima' => 'success',
                                            'Ditolak' => 'danger',
                                            default => 'gray',
                                        })
                                        ->helperText(function ($state, $record) {
                                            if ($state === 'Ditolak' && $record->alasan_ditolak) {
                                                return new \Illuminate\Support\HtmlString('
                                                    <div class="mt-2 p-2 rounded bg-danger-50 border border-danger-200">
                                                        <span class="text-xs text-danger-700 font-bold block mb-1 uppercase tracking-wider">Alasan Penolakan:</span>
                                                        <span class="text-sm text-danger-600 leading-relaxed italic">"' . $record->alasan_ditolak . '"</span>
                                                    </div>
                                                ');
                                            }
                                            return null;
                                        }),

                                    // Kolom 2: Tombol Bayar
                                    \Filament\Infolists\Components\Actions::make([
                                        \Filament\Infolists\Components\Actions\Action::make('bayar')
                                            ->label('Bayar Sekarang')
                                            ->icon('heroicon-m-credit-card')
                                            ->color('success')
                                            ->size('sm')
                                            ->url('#')
                                            ->visible(fn ($record) => $record?->status_pendaftaran === 'Menunggu Pembayaran'),
                                    ])
                                    // Menghilangkan label agar sejajar dengan posisi Badge (bukan sejajar judul label)
                                    ->verticalAlignment(\Filament\Support\Enums\VerticalAlignment::End) 
                                ])
                                ->columnSpan(1), // Menjaga grid ini tetap di dalam satu slot kolom utama pendaftaran,
                                
                        TextEntry::make('id_daftar')->label('ID Pendaftaran')->weight(FontWeight::Bold)->color('primary'),
                        TextEntry::make('created_at')->label('Tanggal Daftar')->weight(FontWeight::Bold),
                        TextEntry::make('status_daftar')->label('Status Daftar')->weight(FontWeight::Bold),
                        TextEntry::make('nomor_induk')->label('NIS/Nomor Induk Siswa')->weight(FontWeight::Bold)
                                ->columnSpan(1)
                        ])->columns(4),
                        
                    ]),
                        Section::make('Biodata')
                            // ->description(new \Illuminate\Support\HtmlString('
                            //     <span class="text-danger-600 dark:text-danger-400 font-medium">
                            //         Jika ada Data yang salah atau kurang, Hubungi Pihak Sekolah untuk perubahan.
                            //     </span>
                            // '))
                            ->schema([
                                Grid::make(3)
                                    ->schema([
                                        
                                        TextEntry::make('nama_lengkap')->label('Nama Lengkap')->weight(FontWeight::Bold),
                                        TextEntry::make('nisn')->label('NISN')->weight(FontWeight::Bold),
                                        TextEntry::make('tempat_lahir')
                                        ->label('Tempat, Tanggal Lahir')
                                        ->weight(FontWeight::Bold)
                                        ->formatStateUsing(function ($state, Model $record) {
                                            // Menggabungkan tempat lahir dan tanggal lahir dengan format yang rapi
                                            return "{$state}, " . \Carbon\Carbon::parse($record->tgl_lahir)->translatedFormat('d F Y');
                                        }),
                                    ]),
                                Grid::make(3)
                                    ->schema([
                                        
                                        TextEntry::make('jenis_kelamin')->label('L/P')->weight(FontWeight::Bold),
                                        TextEntry::make('agama')->label('Agama')->weight(FontWeight::Bold),
                                        TextEntry::make('alamatsiswa')->label('Alamat Siswa')->weight(FontWeight::Bold),
                                    ]),
                                Grid::make(3)
                                    ->schema([
                                        
                                        // 1. PROVINSI
                                        TextEntry::make('provinsi')
                                            ->label('Provinsi')
                                            ->weight(\Filament\Support\Enums\FontWeight::Bold)
                                            ->formatStateUsing(fn ($state) => \Laravolt\Indonesia\Models\Province::where('code', $state)->orWhere('name', $state)->first()?->name ?? $state),

                                        // 2. KOTA / KABUPATEN
                                        TextEntry::make('kabupaten')
                                            ->label('Kota/Kabupaten')
                                            ->weight(\Filament\Support\Enums\FontWeight::Bold)
                                            ->formatStateUsing(fn ($state) => \Laravolt\Indonesia\Models\City::where('code', $state)->orWhere('name', $state)->first()?->name ?? $state),
                                        // 3. KECAMATAN
                                        TextEntry::make('kecamatan')
                                            ->label('Kecamatan')
                                            ->weight(\Filament\Support\Enums\FontWeight::Bold)
                                            ->formatStateUsing(fn ($state) => \Laravolt\Indonesia\Models\District::where('code', $state)->orWhere('name', $state)->first()?->name ?? $state),
                                    ]),
                                Grid::make(3)
                                    ->schema([
                                        // 4. KELURAHAN
                                        TextEntry::make('kelurahan')
                                            ->label('Kelurahan')
                                            ->weight(\Filament\Support\Enums\FontWeight::Bold)
                                            ->formatStateUsing(fn ($state) => \Laravolt\Indonesia\Models\Village::where('code', $state)->orWhere('name', $state)->first()?->name ?? $state),
                                        TextEntry::make('kode_pos')->label('Kode Pos')->weight(FontWeight::Bold),
                                        
                                        ]),
                                Grid::make(3)
                                    ->schema([
                                        
                                        
                                        
                                    ]),
                            ]),
                        
                        Section::make('Data Kontak')
                            // ->description('Data pribadi pendaftaran')
                            ->schema([
                                Grid::make(3)
                                    ->schema([
                                        TextEntry::make('email_aktif')->label('Email Aktif')->weight(FontWeight::Bold),
                                        TextEntry::make('seluler_aktif')->label('No. Seluler Aktif')->weight(FontWeight::Bold),
                                        TextEntry::make('kode_referral_saya')
                                        ->label('Kode Referral')
                                        ->weight(\Filament\Support\Enums\FontWeight::Bold)
                                        ->color('primary')
                                        ->extraAttributes(fn ($record) => [
                                            'style' => 'display: inline-block; width: auto;',
                                            // Pake $record, jangan $this!
                                            'x-data' => '{ code: "' . ($record->kode_referral_saya ?? '') . '" }',
                                        ])
                                        ->suffixAction(
                                            \Filament\Infolists\Components\Actions\Action::make('copy')
                                                ->icon('heroicon-m-clipboard-document')
                                                ->color('success')
                                                ->action(function ($component) {
                                                    \Filament\Notifications\Notification::make()
                                                        ->title('Berhasil Disalin!')
                                                        ->success()
                                                        ->send();
                                                })
                                                ->extraAttributes([
                                                    'x-on:click' => 'window.navigator.clipboard.writeText(code)',
                                                ])
                                        ),
                                    ]),
                            ]),

                        Section::make('Data Orang Tua')
                        // ->description('Data pribadi pendaftaran')
                        ->schema([
                            Grid::make(3)
                                ->schema([
                                    TextEntry::make('nama_ayah')->label('Nama Ayah')->weight(FontWeight::Bold),
                                    TextEntry::make('pekerjaan_ayah')->label('Pekerjaan Ayah')->weight(FontWeight::Bold),
                                    TextEntry::make('no_telp_ayah')->label('No. Tlp Ayah')->weight(FontWeight::Bold),
                                ]),
                            Grid::make(3)
                            ->schema([
                                TextEntry::make('nama_ibu')->label('Nama Ibu')->weight(FontWeight::Bold),
                                TextEntry::make('pekerjaan_ibu')->label('Pekerjaan Ibu')->weight(FontWeight::Bold),
                                TextEntry::make('no_telp_ibu')->label('No. Tlp Ibu')->weight(FontWeight::Bold),
                            ]),
                        ]),

                        Section::make('Dokumen Berkas')
                            ->visible(fn ($record) => $record->status_pendaftaran === 'Daftar Ulang')
                            ->description(new \Illuminate\Support\HtmlString('<b class="text-slate-900">Preview Berkas (Klik Berkas untuk memperbesar)</b>'))
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        ViewEntry::make('file_kk')
                                            ->label('Kartu Keluarga')
                                            ->view('filament.components.file-preview'),

                                        ViewEntry::make('file_ktp_kts')
                                            ->label('KTP / KTS')
                                            ->view('filament.components.file-preview'),

                                        ViewEntry::make('file_akta')
                                            ->label('Akta Kelahiran')
                                            ->view('filament.components.file-preview'),

                                        ViewEntry::make('file_ijazah')
                                            ->label('Ijazah')
                                            ->view('filament.components.file-preview'),
                                    ]),
                            ]),

                        Section::make('Dokumen pindahan')
                            ->visible(fn ($record) => $record->status_daftar === 'Pindahan')
                            ->description(new \Illuminate\Support\HtmlString('<b class="text-slate-900">Preview Berkas (Klik Berkas untuk memperbesar)</b>'))
                            ->schema([
                                Grid::make(3)
                                    ->schema([
                                        ViewEntry::make('file_surat_permohonan_pindah')
                                            ->label('Surat Permohonan Pindah')
                                            ->view('filament.components.file-preview'),

                                        ViewEntry::make('file_surat_mutasi')
                                            ->label('Surat Mutasi')
                                            ->view('filament.components.file-preview'),

                                        ViewEntry::make('file_rapor')
                                            ->label('Raport')
                                            ->view('filament.components.file-preview'),
                                    ]),
                            ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_lengkap')->searchable(),
                Tables\Columns\TextColumn::make('nisn'),
                Tables\Columns\TextColumn::make('status_pendaftaran')->badge(),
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
            'index' => Pages\ViewBiodataSiswa::route('/'),
            // 'create' => Pages\CreateBiodataSiswa::route('/create'),
            // 'edit' => Pages\EditBiodataSiswa::route('/{record}/edit'),
        ];
    }
}
