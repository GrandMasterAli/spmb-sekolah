<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Hash;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Support\Enums\FontWeight;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    // AKTIFKAN FILTER TENANT (SEKOLAH)
    protected static bool $isScopedToTenant = true;

    protected static ?string $tenantOwnershipRelationshipName = 'sekolahs';

    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi User')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Alamat Email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->revealable()
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $context): bool => $context === 'create'),
                        Select::make('roles')
                            ->label('Role / Jabatan')
                            ->relationship('roles', 'name')
                            ->multiple()
                            ->preload()
                            ->searchable(),
                    ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('No')->rowIndex(),
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    // Teks jadi Bold jika is_read adalah false
                    ->weight(fn ($record) => $record->is_read ? FontWeight::Medium : FontWeight::Bold),
                
                TextColumn::make('email')
                    ->searchable()
                    ->sortable()
                    ->weight(fn ($record) => $record->is_read ? FontWeight::Medium : FontWeight::Bold),

                TextColumn::make('roles.name')
                    ->label('Role')
                    ->badge()
                    ->color('info'),
                
                TextColumn::make('created_at')
                    ->label('Tgl Daftar')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->weight(fn ($record) => $record->is_read ? FontWeight::Medium : FontWeight::Bold),
            ])
            ->filters([
                SelectFilter::make('roles')
                    ->relationship('roles', 'name')
                    ->preload(),
                
                // Tambahkan filter is_read agar Anda bisa melihat mana yang belum dibaca
                Tables\Filters\TernaryFilter::make('is_read')
                    ->label('Status Baca')
            ])
            ->actions([
    Tables\Actions\EditAction::make()
        // Mengambil kontrol penuh saat tombol diklik
        ->action(function ($record, array $data, Tables\Actions\EditAction $action) {
            // Paksa update ke database
            $record->is_read = true;
            $record->save();
            
            // Lanjutkan proses edit bawaan Filament
            $action->process(function () use ($record, $data) {
                $record->update($data);
            });
        }),
    Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}