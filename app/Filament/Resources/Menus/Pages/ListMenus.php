<?php

namespace App\Filament\Resources\Menus\Pages;

use App\Filament\Resources\Menus\MenuResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMenus extends ListRecords
{
    protected static string $resource = MenuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Kodingan awal kamu tetap di sini
            Actions\CreateAction::make()
                ->label('Tambah Menu Baru'),

            // Tambahan kodingan terbaru untuk QR Code
            Actions\Action::make('cetak_qr')
                ->label('Cetak QR Menu')
                ->color('success')
                ->icon('heroicon-o-qr-code')
                ->url(fn () => route('generate-qr'))
                ->openUrlInNewTab(),
        ];
    }
}
