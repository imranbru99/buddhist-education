<?php

namespace App\Filament\DeskWidgets;

use App\Models\DharmaClass;
use App\Models\CircleMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Classes', (string) DharmaClass::query()->count())
                ->description('Dharmalesson')
                ->color('primary'),
            Stat::make('Circle', (string) CircleMember::query()->count())
                ->description('Buddhism')
                ->color('success'),
        ];
    }
}
