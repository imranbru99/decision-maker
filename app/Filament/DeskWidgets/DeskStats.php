<?php

namespace App\Filament\DeskWidgets;

use App\Models\Decision;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Decisions', (string) Decision::query()->count())
                ->description('Decideline records')
                ->color('primary'),
        ];
    }
}
