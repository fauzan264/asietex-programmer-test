<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Models\Transaction;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Products', Product::count())
                ->description('Total master products')
                ->icon('heroicon-o-cube'),
            Stat::make('Transactions', Transaction::count())
                ->description('Total transactions')
                ->icon('heroicon-o-shopping-cart'),
            Stat::make('Total Revenue', 'Rp '.number_format(Transaction::sum('grand_total'), 0, ',', '.'))
                ->description('Accumulated transaction value')
                ->icon('heroicon-o-banknotes'),
        ];
    }
}
