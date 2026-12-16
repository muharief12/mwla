<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class MWLADimensionChart extends ChartWidget
{
    protected ?string $heading = 'Dimensi Beban Belajar Dominan';

    protected function getData(): array
    {
        return [
            //
        ];
    }

    protected function getType(): string
    {
        return 'radar';
    }
}
