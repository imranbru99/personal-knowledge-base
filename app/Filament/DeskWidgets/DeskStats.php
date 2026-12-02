<?php

namespace App\Filament\DeskWidgets;

use App\Models\WikiNote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Wiki', (string) WikiNote::query()->count())
                ->description('Ownwiki records')
                ->color('primary'),
        ];
    }
}
