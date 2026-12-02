<?php

namespace App\Filament\DeskWidgets;

use App\Models\FridayReview;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Review', (string) FridayReview::query()->count())
                ->description('Fridayreview records')
                ->color('primary'),
        ];
    }
}
