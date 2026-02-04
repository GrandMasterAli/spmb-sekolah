<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SekolahResource\Pages;
use App\Filament\Resources\SekolahResource\RelationManagers;
use App\Models\Sekolah;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SekolahResource extends Resource
{
    protected static ?string $model = Sekolah::class;

    // Mengubah identitas menu menjadi "Setting"
    protected static ?string $navigationLabel = 'Setting Sekolah';
    protected static ?string $modelLabel = 'Setting Sekolah';
    protected static ?string $pluralModelLabel = 'Setting Sekolah';
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static bool $isScopedToTenant = false;
    
    // Agar tidak masuk ke grup Pendaftaran, biarkan null atau buat grup baru
    protected static ?string $navigationGroup = 'Konfigurasi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Dasar')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('nama_sekolah')
                                ->label('Nama Sekolah')
                                ->required(),
                            Forms\Components\TextInput::make('npsn')
                                ->label('Kode NPSN')
                                ->required(),
                            Forms\Components\TextInput::make('kepala_sekolah')
                                ->label('Nama Kepala Sekolah'),
                            Forms\Components\FileUpload::make('logo')
                                ->label('Logo Sekolah')
                                ->image()
                                ->directory('logos-sekolah')
                                ->imageEditor()
                                // Ganti circleAppearance() menjadi avatar()
                                ->avatar() 
                                // Atau jika ingin kotak tapi tetap rapi:
                                // ->imageEditorViewportAspect('1:1')
                        ]),
                    ]),

                Forms\Components\Section::make('Kontak & Alamat')
                    ->schema([
                        Forms\Components\Textarea::make('alamat')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\Grid::make([
                            'default' => 1, // Di HP hanya 1 kolom (berurutan ke bawah)
                            'lg' => 3,      // Di Desktop jadi 3 kolom sejajar
                        ])
                        ->schema([
                            Forms\Components\TextInput::make('email_sekolah')
                                ->label('Email Sekolah')
                                ->email(),

                            Forms\Components\TextInput::make('telp_lokal')
                                ->label('Telepon Kantor'),

                            // Grouping WhatsApp dan Checkbox agar selalu berdekatan
                            Forms\Components\Group::make([
                                Forms\Components\TextInput::make('telp_seluler')
                                    ->label('Seluler'),

                                Forms\Components\Checkbox::make('has_whatsapp')
                                    ->label('Terhubung ke WhatsApp')
                                    ->extraAttributes(['class' => '-mt-2']), // Menarik sedikit ke atas agar nempel ke input
                            ])
                            ->columnSpan([
                                'default' => 1,
                                'lg' => 1,
                            ]),
                        ]),
                    ]),

                Forms\Components\Section::make('Profil Sekolah')
                    ->collapsible()
                    ->schema([
                        Forms\Components\RichEditor::make('visi')
                            ->label('Visi Sekolah'),
                        Forms\Components\RichEditor::make('misi')
                            ->label('Misi Sekolah'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->circular(),
                Tables\Columns\TextColumn::make('nama_sekolah')
                    ->searchable(),
                Tables\Columns\TextColumn::make('npsn')
                    ->label('NPSN'),
                Tables\Columns\TextColumn::make('kepala_sekolah'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                // Tables\Actions\BulkActionGroup::make([
                // Tables\Actions\DeleteBulkAction::make(),
                // ]),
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
            'index' => Pages\EditSekolah::route('/'),
            // Hapus atau abaikan halaman list/create karena tidak diperlukan
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        // Mengambil ID sekolah (tenant) yang sedang login
        $tenantId = \Filament\Facades\Filament::getTenant()->id;

        // Hanya tampilkan data sekolah yang ID-nya cocok dengan sekolah saat ini
        return parent::getEloquentQuery()->where('id', $tenantId);
    }

    public static function canCreate(): bool
    {
        // Menghilangkan tombol 'New Setting Sekolah'
        return false;
    }
}
