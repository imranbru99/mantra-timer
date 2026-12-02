<?php

namespace App\Filament\DeskWidgets;

use App\Models\MalaSit;
use App\Models\CircleMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Timer', (string) MalaSit::query()->count())
                ->description('Malabead')
                ->color('primary'),
            Stat::make('Families', (string) CircleMember::query()->count())
                ->description('Hinduism')
                ->color('success'),
        ];
    }
}
