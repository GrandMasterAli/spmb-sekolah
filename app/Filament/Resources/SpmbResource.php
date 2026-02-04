<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SpmbResource\Pages;
use App\Filament\Resources\SpmbResource\RelationManagers;
use App\Models\Spmb;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Carbon;
use Filament\Tables\Actions\ViewAction; // Import di bagian atas
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ActionGroup;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\Grid;
use Filament\Support\Enums\FontWeight;
use Filament\Infolists\Components\ViewEntry;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use Filament\Tables\Filters\SelectFilter;
use App\Models\StatusPpdb;
use Filament\Facades\Filament;
use Filament\Infolists\Components\IconEntry;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Get;
use App\Models\KelasKursi;

class SpmbResource extends Resource
{
    protected static ?string $model = Spmb::class;

    protected static ?string $navigationGroup = 'Pendaftaran';

    protected static ?int $navigationSort = 30;
    protected static ?string $navigationLabel = 'PPDB';
    protected static ?string $modelLabel = 'PPDB';
    protected static ?string $slug = 'ppdb';    
    protected static ?string $pluralModelLabel = 'PPDB';   

    protected static bool $isScopedToTenant = true;
    protected static bool $isCluster = true;

    // TAMBAHKAN BARIS INI (Sesuaikan dengan nama relasi di Model Siswa)
    protected static ?string $tenantOwnershipRelationshipName = 'sekolah'; 

    protected static ?string $navigationIcon = 'heroicon-o-user-plus';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $tenantId = Filament::getTenant()->id;

        // 1. Cari Status PPDB yang sedang aktif (is_bukapendaftaran = true) untuk sekolah ini
        $statusAktif = StatusPpdb::where('sekolah_id', $tenantId)
            ->where('is_bukapendaftaran', true)
            ->first();

        // 2. Jika ada pendaftaran yang aktif, filter tabel PPDB berdasarkan Tahun Ajaran & Gelombang tersebut
        if ($statusAktif) {
            return $query->where('tahun_ajaran_id', $statusAktif->tahun_ajaran_id)
                        ->where('gelombang_id', $statusAktif->gelombang_id);
        }

        // 3. Jika tidak ada yang aktif, biarkan muncul semua data
        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Wizard::make([
                    Forms\Components\Wizard\Step::make('Data Diri & Status')
                        ->schema([
                            Forms\Components\Select::make('jalur_pendaftaran_id')
                            ->label('Jalur Pendaftaran')
                            ->options(\App\Models\JalurPendaftaran::pluck('nama_jalur', 'id'))
                            ->required()
                            ->searchable(),
                            Forms\Components\Select::make('status_daftar')
                                ->options([
                                    'Baru' => 'Daftar Baru',
                                    'Pindahan' => 'Pindahan',
                                ])
                                ->required()
                                ->native(false),
                            Forms\Components\Grid::make(2) // Angka 2 ini yang bikin sejajar kiri-kanan
                                ->schema([
                                    Forms\Components\TextInput::make('nisn')
                                        ->label('NISN')
                                        ->numeric()
                                        ->length(10)
                                        ->required(),
                                        
                                    Forms\Components\TextInput::make('nomor_induk')
                                        ->label('Nomor Induk (Otomatis)')
                                        ->numeric()
                                        ->disabled()
                                        // Hilangkan required di sini karena ini diisi sistem saat "Diterima", 
                                        // kalau required nanti Admin gak bisa simpan pendaftar baru.
                                        ->dehydrated(), 
                                ]),
                            Forms\Components\Grid::make(2) // Angka 2 ini yang bikin sejajar kiri-kanan
                                ->schema([
                                    Forms\Components\TextInput::make('nama_lengkap')
                                        ->required(),
                                        
                                    Forms\Components\TextInput::make('kode_referral_saya')
                                        ->label('Kode Referal Siswa')
                                        ->disabled()
                                        // Hilangkan required di sini karena ini diisi sistem saat "Diterima", 
                                        // kalau required nanti Admin gak bisa simpan pendaftar baru.
                                        ->dehydrated(), 
                                ]),
                            Forms\Components\Grid::make(2)->schema([
                                Forms\Components\TextInput::make('tempat_lahir')->required(),
                                DatePicker::make('tgl_lahir')
                                ->locale('id')
                                ->label('Tanggal Lahir')
                                ->required()
                                ->native(false)
                                ->displayFormat('d/m/Y')
                                ->format('Y-m-d')
                                // Fungsi di bawah ini yang akan memaksa data tampil saat edit
                                ->afterStateHydrated(function (DatePicker $component, $state) {
                                    if ($state instanceof Carbon) {
                                        $component->state($state->format('Y-m-d'));
                                    } elseif (is_string($state)) {
                                        $component->state(Carbon::parse($state)->format('Y-m-d'));
                                    }
                                }),
                            ]),
                            Forms\Components\Grid::make(2)->schema([
                                    Forms\Components\Select::make('agama')
                                    ->options([
                                        'Islam' => 'Islam',
                                        'Kristen' => 'Kristen',
                                        'Katolik' => 'Katolik',
                                        'Hindu' => 'Hindu',
                                        'Budha' => 'Budha',
                                        'Konghucu' => 'Konghucu'
                                    ])
                                    ->required(),
                                Forms\Components\Select::make('jenis_kelamin')
                                    ->options(['Laki-laki' => 'Laki-laki', 'Perempuan' => 'Perempuan'])
                                    ->required(),
                            ]),
                            
                            Forms\Components\Textarea::make('alamatsiswa')->label('Alamat Siswa')->required(),
                        ]),

                    Forms\Components\Wizard\Step::make('Data Orang Tua')
                        ->schema([
                            Forms\Components\TextInput::make('nama_ayah')->label('Nama Ayah')->required(),
                            Forms\Components\TextInput::make('pekerjaan_ayah')->label('Pekerjaan Ayah')->required(),
                            Forms\Components\TextInput::make('nama_ibu')->label('Nama Ibu')->required(),
                            Forms\Components\TextInput::make('pekerjaan_ibu')->label('Pekerjaan Ibu')->required(),
                            Forms\Components\TextInput::make('no_telp_ortu')->label('No. Tlp Ayah/Ibu/Wali')->numeric()->required(),
                        ]),

                    Forms\Components\Wizard\Step::make('Dokumen Berkas')
                        ->schema([
                            Forms\Components\Grid::make(2)->schema([
                                Forms\Components\FileUpload::make('file_kk')
                                    ->label('Kartu Keluarga (Wajib)')
                                    ->directory('siswas/kk')
                                    ->openable()
                                    ->required(),
                                Forms\Components\FileUpload::make('file_ktp_kts')
                                    ->label('KTP / Kartu Siswa (Wajib)')
                                    ->directory('siswas/ktp')
                                    ->openable()
                                    ->required(),
                                Forms\Components\FileUpload::make('file_akta')
                                    ->label('Akta Kelahiran (Wajib)')
                                    ->directory('siswas/akta')
                                    ->openable()
                                    ->required(),
                                Forms\Components\FileUpload::make('file_ijazah')
                                    ->label('Ijazah Sebelumnya (Opsional)')
                                    ->directory('siswas/ijazah')
                                    ->openable(),
                            ]),
                            
                            Forms\Components\Section::make('Dokumen Pindahan')
                                ->description('Berkas khusus untuk status pendaftaran Pindahan')
                                ->schema([
                                    Forms\Components\FileUpload::make('file_surat_permohonan_pindah')
                                        ->label('Surat Permohonan Pindah Ortu')
                                        ->directory('siswas/pindahan')
                                        ->openable()
                                        ->required(fn ($get) => $get('status_daftar') === 'Pindahan'),
                                    Forms\Components\FileUpload::make('file_surat_mutasi')
                                        ->label('Surat Keterangan Pindah (Mutasi)')
                                        ->directory('siswas/pindahan')
                                        ->openable()
                                        ->required(fn ($get) => $get('status_daftar') === 'Pindahan'),
                                    Forms\Components\FileUpload::make('file_rapor')
                                        ->label('Rapor Asli & Fotokopi')
                                        ->directory('siswas/pindahan')
                                        ->openable()
                                        ->required(fn ($get) => $get('status_daftar') === 'Pindahan'),
                                ])
                                ->visible(fn ($get) => $get('status_daftar') === 'Pindahan')
                                ->columns(2),
                        ]),

                    Forms\Components\Wizard\Step::make('Status Akhir')
                        ->schema([
                            Forms\Components\TextInput::make('asal_sekolah'),
                            Forms\Components\TextInput::make('tahun_lulus')->numeric(),
                            Forms\Components\Select::make('status_pendaftaran')
                                ->options([
                                    'Menunggu Pembayaran' => 'Menunggu Pembayaran',
                                    'Antrian Verifikasi' => 'Antrian Verifikasi',
                                    'Verifikasi' => 'Verifikasi',
                                    'Daftar Ulang' => 'Daftar Ulang',
                                    'Diterima' => 'Diterima',
                                    'Ditolak' => 'Ditolak',
                                ])
                                ->default('Antrian Verifikasi')
                                ->required()
                                ->native(false)
                                ->disabled() // <--- Membuat field tidak bisa diubah
                                ->dehydrated(), // <--- Tetap mengirimkan nilai saat form disimpan (opsional)
                        ]),
                ])->columnSpanFull()
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Grid::make(4)
                    ->schema([
                        Section::make('Informasi Pendaftaran')
                        ->schema([
                            TextEntry::make('tahunAjaran.tahun_ajaran')
                                ->label('Tahun Pelajaran')->weight(FontWeight::Bold),
                            TextEntry::make('gelombang.nama_gelombang')
                                ->label('Gelombang')->weight(FontWeight::Bold),
                            TextEntry::make('jurusan.nama_jurusan')
                                ->label('Jurusan')->weight(FontWeight::Bold),
                            TextEntry::make('status_pendaftaran')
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
                                TextEntry::make('kode_referral_saya')->label('Kode Refferal')->weight(FontWeight::Bold),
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
                    ->visible(fn ($record) => $record->status_pendaftaran === 'Daftar Ulang')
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
                Tables\Columns\TextColumn::make('No')
                ->rowIndex(),
                Tables\Columns\TextColumn::make('tahunAjaran.tahun_ajaran')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Tahun Ajaran')
                    ->sortable()
                    ->searchable(),

                // Menampilkan kolom nama_gelombang dari tabel gelombangs
                Tables\Columns\TextColumn::make('gelombang.nama_gelombang')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Gel')
                    ->badge() // Membuat tampilan angka gelombang lebih menarik
                    ->sortable(),

                // Tables\Columns\TextColumn::make('id_daftar')
                //     ->label('ID Daftar')
                //     ->searchable(),

                Tables\Columns\TextColumn::make('nama_lengkap')
                    ->label('Nama Siswa')
                    ->limit(15)
                    ->searchable(),
                // Tables\Columns\TextColumn::make('nisn')->searchable(),
            
                Tables\Columns\TextColumn::make('jurusan.nama_jurusan')
                    ->toggleable(isToggledHiddenByDefault: false)
                    ->label('Jurusan')
                    ->limit(15)
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('status_daftar')->label('Status Daftar')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: false),
                
                Tables\Columns\TextColumn::make('status_pendaftaran')
                    ->label('Status')
                    ->badge() // Menggantikan BadgeColumn di Filament v3
                    ->toggleable(isToggledHiddenByDefault: false)
                    ->color(fn (string $state): string => match ($state) {
                        'Menunggu Pembayaran', 'Ditolak' => 'danger',
                        'Antrian Verifikasi' => 'gray',
                        'Verifikasi' => 'warning',
                        'Daftar Ulang' => 'info',
                        'Diterima' => 'success',
                        default => 'danger',
                    }),
                    Tables\Columns\TextColumn::make('nomor_induk')
                    ->label('NIS')
                    ->copyable() // Biar bisa langsung dicopy
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')->label('Tgl Daftar')->date('d/m/Y')->toggleable(isToggledHiddenByDefault: true),
                // TextColumn::make('tgl_lahir')
                // ->label('Tgl Lahir')
                // ->date('d M Y') // Contoh tampilan: 27 Jan 2026
                // ->sortable(),
                // Tables\Columns\IconColumn::make('status_bayar')
                //     ->toggleable(isToggledHiddenByDefault: false)
                //     ->label('Pembayaran')
                //     ->boolean() // Otomatis memberikan ikon centang (hijau) untuk 1 dan silang (merah) untuk 0
                //     ->sortable(),
            ])
            ->recordClasses(fn (Model $record) => match ($record->is_read) {
                false => 'bg-primary-50/50 dark:bg-primary-500/10 font-bold', // Warna biru muda & Bold jika belum dibaca
                true => null,
            })
            ->header(function () {
                // 1. Ambil tenant (sekolah) yang sedang aktif
                $tenantId = \Filament\Facades\Filament::getTenant()?->id;

                $settingAktif = \App\Models\StatusPpdb::with(['tahunAjaran', 'gelombang'])
                    ->where('is_bukapendaftaran', true)
                    ->where('sekolah_id', $tenantId) // Filter sekolah
                    ->first();

                $tahun = $settingAktif?->tahunAjaran?->tahun_ajaran
                        ?? \App\Models\TahunAjaran::where('status_tahun_ajaran', true)
                            ->where('sekolah_id', $tenantId) // Tambahkan filter ini agar tidak bocor ke sekolah lain
                            ->first()?->tahun_ajaran
                        ?? '-';

                $gelombang = $settingAktif?->gelombang?->nama_gelombang
                            ?? '-';

                return view('filament.tables.header-custom', [
                    'recordTitle' => "Tahun Ajaran $tahun Gelombang $gelombang",
                ]);
            })
            ->defaultSort('id', 'desc')
            ->filters([
                // 1. Filter Status Daftar (Menggunakan Radio)
                Tables\Filters\Filter::make('status_daftar')
                    ->form([
                        \Filament\Forms\Components\Radio::make('status_daftar')
                            ->label('Status Daftar')
                            ->options([
                                'Baru' => 'Siswa Baru',
                                'Pindahan' => 'Siswa Pindahan',
                            ]),
                    ])
                    ->query(function (\Illuminate\Database\Eloquent\Builder $query, array $data): \Illuminate\Database\Eloquent\Builder {
                        return $query->when(
                            $data['status_daftar'],
                            fn ($query, $value) => $query->where('status_daftar', $value)
                        );
                    })
                    ->indicateUsing(function (array $data): ?string {
                        if (! $data['status_daftar']) return null;
                        return 'Status: ' . ($data['status_daftar'] === 'Baru' ? 'Siswa Baru' : 'Siswa Pindahan');
                    }),

                // 2. Filter Status Pendaftaran (Menggunakan Radio)
                Tables\Filters\Filter::make('status_pendaftaran')
                    ->form([
                        \Filament\Forms\Components\Radio::make('status_pendaftaran')
                            ->label('Status Pendaftaran')
                            ->options([
                                'Menunggu Pembayaran' => 'Menunggu Pembayaran',
                                'Antrian Verifikasi' => 'Antrian Verifikasi',
                                'Verifikasi' => 'Verifikasi',
                                'Daftar Ulang' => 'Daftar Ulang',
                                'Diterima' => 'Diterima',
                                'Ditolak' => 'Ditolak',
                            ])->columns(2),
                    ])
                    ->query(function (\Illuminate\Database\Eloquent\Builder $query, array $data): \Illuminate\Database\Eloquent\Builder {
                        return $query->when(
                            $data['status_pendaftaran'],
                            fn ($query, $value) => $query->where('status_pendaftaran', $value)
                        );
                    })
                    ->indicateUsing(function (array $data): ?string {
                        if (! $data['status_pendaftaran']) return null;
                        return 'Proses: ' . $data['status_pendaftaran'];
                    }),

                Tables\Filters\SelectFilter::make('tahun_ajaran_id')
                    ->label('Tahun Ajaran')
                    ->relationship('tahunAjaran', 'tahun_ajaran', fn ($query) => $query->orderBy('tahun_ajaran', 'desc'))
                    ->searchable()
                    ->preload(),

                // Filter Gelombang (Menampilkan semua gelombang milik sekolah ini)
                Tables\Filters\SelectFilter::make('gelombang_id')
                    ->label('Gelombang')
                    ->relationship('gelombang', 'nama_gelombang', fn ($query) => $query->orderBy('nama_gelombang', 'desc'))
                    ->searchable()
                    ->preload(),


                    // Filter Jurusan (Menggunakan Select)
                Tables\Filters\SelectFilter::make('jurusan_id')
                    ->label('Jurusan')
                    ->relationship('jurusan', 'nama_jurusan') // Mengambil nama dari relasi 'jurusan' di model Spmb
                    ->searchable()
                    ->preload()
                    ->placeholder('Semua Jurusan'),
                
                // Tables\Filters\TernaryFilter::make('status_bayar')
                //     ->label('Filter Pembayaran')
                //     ->placeholder('Semua Status')
                //     ->trueLabel('Sudah Lunas')
                //     ->falseLabel('Belum Lunas'),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()
                        ->label('Detail')
                        ->color('info')
                        ->icon('heroicon-o-eye')
                        ->mutateRecordDataUsing(function ($record, array $data): array {
                        $record->update(['is_read' => true]);
                        return $data;
                    }),

                    Tables\Actions\Action::make('updateStatus')
                        ->label('Update Status')
                        ->icon('heroicon-o-arrow-path')
                        ->color('success')
                        ->mountUsing(fn (\Filament\Forms\ComponentContainer $form, \Illuminate\Database\Eloquent\Model $record) => $form->fill([
                            'status_pendaftaran' => $record->status_pendaftaran,
                        ]))
                    ->form([
                        Forms\Components\Select::make('status_pendaftaran')
                            ->label('Status Pendaftaran')
                            ->options([
                                'Menunggu Pembayaran' => 'Menunggu Pembayaran',
                                'Antrian Verifikasi' => 'Antrian Verifikasi',
                                'Verifikasi' => 'Verifikasi',
                                'Daftar Ulang' => 'Daftar Ulang',
                                'Diterima' => 'Diterima',
                                'Ditolak' => 'Ditolak',
                            ])
                            ->native(false)
                            ->required()
                            ->live() // Memaksa form merender ulang saat nilai ini berubah
                            ->afterStateUpdated(function ($state, $record) {
                                // Jika status diganti menjadi APAPUN selain 'Diterima'
                                if ($state !== 'Diterima' && $record) {
                                    $record->update([
                                        'nomor_induk' => null,
                                        'kode_referral_saya' => null,
                                        'kelas_kursi_id' => null, // Sekalian kosongkan kelasnya biar kursi nambah lagi
                                    ]);
                                }
                            })
                            ->rules([
                                fn (\Filament\Forms\Get $get, $record): \Closure => function (string $attribute, $value, \Closure $fail) use ($get, $record) {
                                    if ($value === 'Diterima') {
                                        // Cek di form, kalau kosong ambil dari data database ($record)
                                        $jurusanId = $get('jurusan_id') ?? $record?->jurusan_id;

                                        if (! $jurusanId) {
                                            return; // Jangan validasi kalau jurusan beneran gak ada
                                        }

                                        // 1. Hitung total kapasitas kursi
                                        $totalKursi = \App\Models\KelasKursi::where('jurusan_id', $jurusanId)->sum('jumlah_kursi');

                                        // 2. Hitung yang sudah Diterima (kecuali diri sendiri)
                                        $totalDiterima = \App\Models\Spmb::where('jurusan_id', $jurusanId)
                                            ->where('status_pendaftaran', 'Diterima')
                                            ->when($record, fn ($query) => $query->where('id', '!=', $record->id))
                                            ->count();

                                        // 3. Eksekusi
                                        if ($totalKursi <= 0) {
                                            $fail("Gagal: Kuota kursi untuk jurusan ini belum di-setting (Kapasitas: 0 Kursi).");
                                        } elseif ($totalDiterima >= $totalKursi) {
                                            $fail("Gagal: Kursi untuk jurusan ini sudah penuh! (Kapasitas: {$totalKursi} Kursi)");
                                        }
                                    }
                                },
                            ])
                            ->selectablePlaceholder(false),
                        Textarea::make('alasan_ditolak')
                            ->label('Alasan Ditolak')
                            ->placeholder('Contoh: Berkas Ijazah tidak terbaca atau tidak valid. Kursi Penuh. Dll')
                            ->rows(3)
                            // Field ini HANYA muncul jika status_pendaftaran bernilai 'Ditolak'
                            ->hidden(fn (Get $get): bool => $get('status_pendaftaran') !== 'Ditolak')
                            // Wajib diisi jika statusnya 'Ditolak'
                            ->required(fn (Get $get): bool => $get('status_pendaftaran') === 'Ditolak')
                            ->columnSpanFull(),
                    ])
                    ->action(function (Model $record, array $data): void {
                        $record->update([
                            'status_pendaftaran' => $data['status_pendaftaran'],
                            // Jika status 'Ditolak', simpan alasan_ditolak, jika tidak, set jadi null
                            'alasan_ditolak' => ($data['status_pendaftaran'] === 'Ditolak') ? $data['alasan_ditolak'] : null,
                        ]);

                        Notification::make()
                            ->title('Status Berhasil Diperbarui')
                            ->success()
                            ->send();
                    }),
                    EditAction::make()
                        ->label('Edit'),
                    Tables\Actions\Action::make('hapus_lengkap')
                        ->label('Delete')
                        ->icon('heroicon-m-trash')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Hapus Pendaftaran')
                        ->modalDescription('Data Pendaftaran dan Akun User akan dihapus permanen. Lanjutkan?')
                        ->action(function ($record) {
                        // 1. Ambil User ID langsung dari kolom di tabel spmbs
                        $userId = $record->id; 

                        // 2. MODIFIKASI DATA SPMB (NISN & Email) agar bisa digunakan lagi
                        $suffix = '-deleted-' . now()->timestamp;
                        $record->update([
                            'nisn' => $record->nisn . $suffix,
                            'email_aktif' => $record->email_aktif . $suffix,
                        ]);

                        // 3. SOFT DELETE DATA SPMB
                        $record->delete(); 

                        // 4. HAPUS PAKSA USER (Menggunakan Model User secara langsung)
                        if ($userId) {
                            \App\Models\User::where('id_siswa', $userId)->forceDelete();
                        }

                        \Filament\Notifications\Notification::make()
                            ->title('Berhasil!')
                            ->success()
                            ->send();
                    })
                ]),
            ])
            ->recordClasses(fn ($record) => $record->is_read 
            ? null 
            : 'font-bold border-l-4 border-yellow-500 bg-yellow-50/50 dark:bg-yellow-500/10')
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // 1. Aksi Hapus Massal Custom
                    Tables\Actions\BulkAction::make('hapusMassal')
                        ->label('Hapus Terpilih')
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(function (\Illuminate\Support\Collection $records) {
                            foreach ($records as $record) {
                                $suffix = '-deleted-' . now()->timestamp;
                                
                                // Modifikasi data unik agar tidak duplicate key saat daftar lagi
                                $record->update([
                                    'nisn' => $record->nisn . $suffix,
                                    'email_aktif' => $record->email_aktif . $suffix,
                                ]);

                                $userId = $record->id;
                                $record->delete(); // Soft Delete SPMB

                                // Force Delete User Terkait
                                if ($userId) {
                                    \App\Models\User::where('id_siswa', $userId)->forceDelete();
                                }
                            }
                            \Filament\Notifications\Notification::make()
                                ->title('Data Berhasil Dihapus')
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),

                    // 2. Aksi Update Status Massal
                    Tables\Actions\BulkAction::make('updateStatusMassal')
                        ->label('Update Status')
                        ->icon('heroicon-o-arrow-path')
                        ->form([
                            Forms\Components\Select::make('status_pendaftaran')
                                ->options([
                                    'Menunggu Pembayaran' => 'Menunggu Pembayaran',
                                    'Antrian Verifikasi' => 'Antrian Verifikasi',
                                    'Verifikasi' => 'Verifikasi',
                                    'Daftar Ulang' => 'Daftar Ulang',
                                    'Diterima' => 'Diterima',
                                    'Ditolak' => 'Ditolak',
                                ])
                                ->required(),
                        ])
                        ->action(function (\Illuminate\Support\Collection $records, array $data) {
                            foreach ($records as $record) {
                                $record->update([
                                    'status_pendaftaran' => $data['status_pendaftaran']
                                ]);
                            }
                            \Filament\Notifications\Notification::make()
                                ->title('Status Berhasil Diperbarui')
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),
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
            'index' => Pages\ListSpmbs::route('/'),
            'create' => Pages\CreateSpmb::route('/create'),
            'view' => Pages\ViewSpmb::route('/{record}'), // Tambahkan ini
            'edit' => Pages\EditSpmb::route('/{record}/edit'),
        ];
    }
}
