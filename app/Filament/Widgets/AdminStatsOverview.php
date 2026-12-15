<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Matkul Aktif', 4),
            Stat::make('Kategori Beban Kerja Mental', 'Rendah'),
            Stat::make('Dimensi Dominan', 'Temporal Demand'),
        ];
    }
}
