<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GelombangResource\Pages;
use App\Filament\Resources\GelombangResource\RelationManagers;
use App\Models\Gelombang;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\RestoreAction;

class GelombangResource extends Resource
{
    protected static ?string $model = Gelombang::class;

    // Masukkan ke grup Pendaftaran
    protected static ?string $navigationGroup = 'Pendaftaran';
    
    // Urutan kedua
    protected static ?int $navigationSort = 25;
    protected static ?string $navigationIcon = 'heroicon-o-variable';
    protected static ?string $navigationLabel = 'Gelombang';
    protected static ?string $pluralModelLabel = 'Gelombang';
    protected static ?string $modelLabel = 'Gelombang';

    protected static bool $isScopedToTenant = true;
    protected static bool $isCluster = false;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_gelombang')
                    ->numeric() // Memastikan hanya angka 1,2,3
                    ->required(),
                Forms\Components\Toggle::make('status_gelombang')
                    ->label('Status Aktif')
                    ->inline(false),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('No')
                ->rowIndex(),
                TextColumn::make('nama_gelombang')
                ->label('Gelombang')
                ->badge() // Membuat tampilan angka lebih menarik
                ->sortable()
                ->searchable(),
            
                IconColumn::make('status_gelombang')
                    ->label('Status Aktif')
                    ->boolean(),
                
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                DeleteAction::make(), 
            
                // Tambahkan ini jika Admin perlu me-restore atau hapus permanen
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
            'index' => Pages\ListGelombangs::route('/'),
            'create' => Pages\CreateGelombang::route('/create'),
            'edit' => Pages\EditGelombang::route('/{record}/edit'),
        ];
    }
}
