<?php

namespace App\Filament\DeskWidgets;

use App\Models\LandingPage;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Pages', (string) LandingPage::query()->count())
                ->description('Landlog records')
                ->color('primary'),
        ];
    }
}
