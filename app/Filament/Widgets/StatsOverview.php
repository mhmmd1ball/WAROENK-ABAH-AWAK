<?php

namespace App\Filament\Widgets;

use App\Models\Menu;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Semua Menu', Menu::count())
                ->description('Total koleksi menu saat ini')
                ->descriptionIcon('heroicon-m-squares-2x2')
                ->color('primary'),

            Stat::make('Jumlah Makanan', Menu::where('category', 'Makanan')->count())
                ->description('Menu kategori makanan')
                ->descriptionIcon('heroicon-m-cake')
                ->color('warning'),

            Stat::make('Jumlah Minuman', Menu::where('category', 'Minuman')->count())
                ->description('Menu kategori minuman')
                ->descriptionIcon('heroicon-m-beaker')
                ->color('info'),

            Stat::make('Menu Habis', Menu::where('is_available', false)->count())
                ->description('Menu yang sedang tidak tersedia')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger'),
        ];
    }
}
