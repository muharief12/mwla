<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class CourseChart extends ChartWidget
{
    protected ?string $heading = 'Beban Belajar Matkul Dominan';

    protected function getData(): array
    {
        return [
            //
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
