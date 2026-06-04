<?php

namespace App\Filament\Resources\Menus;

use App\Filament\Resources\Menus\Pages;
use App\Models\Menu;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\ToggleButtons;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\SelectFilter;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Filament\Tables\Actions\Action;

class MenuResource extends Resource
{
    protected static ?string $model = Menu::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $recordTitleAttribute = 'name';

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        return [
            'Kategori' => $record->category,
            'Harga' => 'Rp ' . number_format($record->price, 0, ',', '.'),
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->label('Nama Menu (Kopi/Non-Kopi)'),

                TextInput::make('price')
                    ->numeric()
                    ->prefix('Rp')
                    ->required()
                    ->label('Harga'),

                FileUpload::make('image') // sesuaikan dengan nama kolom di database kamu
                    ->image()
                    ->disk('public') // <--- Tambahkan baris ini
                    ->directory('menus') // Menentukan folder di dalam 'public'
                    ->required(),

                Textarea::make('description')
                    ->label('Deskripsi Singkat')
                    ->columnSpanFull(),

                ToggleButtons::make('category')
                    ->options([
                        'Makanan' => 'Makanan',
                        'Minuman' => 'Minuman',
                    ])
                    ->icons([
                        'Makanan' => 'heroicon-o-cake', // Opsional: tambah ikon
                        'Minuman' => 'heroicon-o-beaker',
                    ])
                    ->colors([
                        'Makanan' => 'warning',
                        'Minuman' => 'info',
                    ])
                    ->inline() // Agar tombol berjejer ke samping
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Foto')
                    ->disk('public')
                    ->visibility('public'), // Pastikan public!

                TextColumn::make('name')
                    ->label('Nama Menu')
                    ->searchable()
                    ->sortable(),


                TextColumn::make('price')
                    ->money('IDR')
                    ->sortable()
                    ->badge() // Menambahkan background pada angka harga
                    ->color('success') // Memberi warna hijau agar terlihat premium
                    ->label('Harga'),

                // ... di dalam table columns ...
                TextColumn::make('category')
                    ->badge() // Membuat tampilan seperti label/kapsul
                    ->color(fn (string $state): string => match ($state) {
                        'Makanan' => 'warning',
                        'Minuman' => 'info',
                    })
                    ->sortable(),

                ToggleColumn::make('is_available')
                    ->label('Tersedia?')
                    ->onIcon('heroicon-m-check-circle')
                    ->offIcon('heroicon-m-x-circle')
                    ->onColor('success')
                    ->offColor('danger'),

            ])
            ->filters([
                TernaryFilter::make('is_available')
                    ->label('Status Stok')
                    ->placeholder('Semua Status')
                    ->trueLabel('Hanya Menu Tersedia')
                    ->falseLabel('Hanya Menu Habis'),

                SelectFilter::make('category')
                    ->label('Filter Kategori')
                    ->options([
                        'Makanan' => 'Makanan',
                        'Minuman' => 'Minuman',
                    ])
                    ->indicator('Kategori'),

            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(), // <-- TOMBOL HAPUS SEKARANG PASTI BISA
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);

    }

    public static function getRelations(): array
    {
        return [

        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMenus::route('/'),
            'create' => Pages\CreateMenu::route('/create'),
            'edit' => Pages\EditMenu::route('/{record}/edit'),
        ];
    }
}
