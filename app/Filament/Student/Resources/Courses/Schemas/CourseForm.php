<?php

namespace App\Filament\Student\Resources\Courses\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('lecture_id')
                    ->required()
                    ->numeric(),
                TextInput::make('title')
                    ->required(),
                Textarea::make('desc')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('year_period')
                    ->required(),
                Select::make('semester')
                    ->options(['ganjil' => 'Ganjil', 'genap' => 'Genap'])
                    ->required(),
                Select::make('status')
                    ->options(['aktif' => 'Aktif', 'selesai' => 'Selesai'])
                    ->default('aktif')
                    ->required(),
            ]);
    }
}
