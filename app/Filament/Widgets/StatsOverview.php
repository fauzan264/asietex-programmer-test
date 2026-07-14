<?php

namespace App\Filament\Widgets;

use App\Models\Item;
use App\Models\Sale;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Master Barang', Item::count())
                ->description('Total data barang')
                ->icon('heroicon-o-archive-box'),
            Stat::make('Transaksi', Sale::count())
                ->description('Total transaksi penjualan')
                ->icon('heroicon-o-shopping-cart'),
            Stat::make('Total Penjualan', 'Rp '.number_format(Sale::sum('total_amount'), 0, ',', '.'))
                ->description('Akumulasi nilai transaksi')
                ->icon('heroicon-o-banknotes'),
        ];
    }
}
