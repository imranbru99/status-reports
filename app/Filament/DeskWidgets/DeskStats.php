<?php

namespace App\Filament\DeskWidgets;

use App\Models\StatusReport;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Status', (string) StatusReport::query()->count())
                ->description('Statusnote records')
                ->color('primary'),
        ];
    }
}
