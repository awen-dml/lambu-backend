<?php

namespace App\Filament\Widgets;

use App\Models\Listing;
use App\Models\Transaction;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class StatsOverview extends BaseWidget
{
    private function getPercentage(int $from, int $to)
    {
        return $to - $from / ($to + $from / 2) * 100;
    }
    protected function getStats(): array
    {
        $listingOfTheMonth = Listing::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()
            ->year)
            ->count();
        $transactionOfTheMonth= Transaction::whereStatus('approved')
            ->whereMonth('created_at', Carbon::now()
            ->month)
            ->whereYear('created_at', Carbon::now()
            ->year);
        $prevTransactions= Transaction::whereStatus('approved')
            ->whereMonth('created_at', Carbon::now()
            ->subMonth()
            ->month)
            ->whereYear('created_at', Carbon::now()
            ->subMonth()
            ->year);
        $transactionPrecentage = $this->
            getPercentage($prevTransactions->count(), $transactionOfTheMonth->count());
        $revenuePrecentage = $this->
            getPercentage($prevTransactions->sum('total_price'), $transactionOfTheMonth->sum('total_price'));
        return [
            Stat::make('New Listing of The month', $listingOfTheMonth),
            Stat::make('Transaction of the month', $transactionOfTheMonth->count())
                ->description($transactionPrecentage > 0 ? "{$transactionPrecentage}% increased" : "{$transactionPrecentage}% decreased")
                ->descriptionIcon($transactionPrecentage > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($transactionPrecentage > 0 ? 'success' : 'danger')
            ,
            Stat::make('Revenue of the month', Number::currency($transactionOfTheMonth->sum('total_price'), 'USD'))
                ->description($revenuePrecentage > 0 ? "{$revenuePrecentage}% increased" : "{$revenuePrecentage}% decreased")
                ->descriptionIcon($revenuePrecentage > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($revenuePrecentage > 0 ? 'success' : 'danger')
            ,
        ];
    }
}
