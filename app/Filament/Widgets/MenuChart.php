<?php

namespace App\Filament\Widgets;

use App\Models\Menu;
use Filament\Widgets\ChartWidget;

class MenuChart extends ChartWidget
{
    // Tanpa kata 'static'
    protected ?string $heading = 'Komposisi Menu';

    protected function getData(): array
    {
        // Mengambil 5 menu dengan jumlah quantity terbanyak di order_items
        $bestSellers = \App\Models\OrderItem::query()
            ->selectRaw('menu_id, SUM(quantity) as total_qty')
            ->groupBy('menu_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Porsi Terjual',
                    'data' => $bestSellers->pluck('total_qty')->toArray(),
                    'backgroundColor' => ['#b45309', '#d97706', '#f59e0b', '#fbbf24', '#fcd34d'],
                ],
            ],
            // Menggunakan kata 'Menu Terhapus' jika data menu tidak ditemukan di database
            'labels' => $bestSellers->map(fn($item) => $item->menu?->name ?? 'Menu Dihapus')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
