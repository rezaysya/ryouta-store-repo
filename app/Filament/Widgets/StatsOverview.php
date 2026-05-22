<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Product;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    // Opsional: Agar data update otomatis tiap 15 detik tanpa refresh
    protected static ?string $pollingInterval = '15s';

    protected function getStats(): array
    {
        return [
            Stat::make('Total Produk', Product::count())
                ->description('Koleksi aktif Ryouta')
                ->descriptionIcon('heroicon-m-shopping-bag', IconPosition::Before)
                ->chart([7, 3, 4, 5, 6, 3, 5, 8])
                ->color('info'),

            Stat::make('Pesanan Pending', Order::where('status', 'pending')->count())
                ->description('Perlu segera diproses')
                ->descriptionIcon('heroicon-m-clock', IconPosition::Before)
                ->color('warning'),

            Stat::make('Pendapatan Bersih', 'Rp ' . number_format(Order::where('status', 'success')->sum('total_price'), 0, ',', '.'))
                ->description('Total penjualan sukses')
                ->descriptionIcon('heroicon-m-arrow-trending-up', IconPosition::Before)
                ->chart([10, 15, 8, 12, 18, 24, 20])
                ->color('success'),
        ];
    }
}