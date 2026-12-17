<?php

namespace App\Filament\Student\Resources\Courses\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CourseInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('lecture.name')
                    ->label('Nama Dosen'),
                TextEntry::make('title')
                    ->label('Mata Kuliah'),
                TextEntry::make('desc')
                    ->label('Deskripsi'),
                TextEntry::make('status')
                    ->badge()
                    ->color(fn(string $state) => match ($state) {
                        'aktif' => 'success',
                        'selesai' => 'danger',
                    }),
                TextEntry::make('year_period')
                    ->label('Periode TA'),
                TextEntry::make('semester')
                    ->badge()
                    ->color(fn(string $state) => match ($state) {
                        'ganjil' => 'success',
                        'genap' => 'info',
                    }),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
