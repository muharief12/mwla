<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class MWLADimensionChart extends ChartWidget
{
    protected ?string $heading = 'M W L A Dimension Chart';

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
