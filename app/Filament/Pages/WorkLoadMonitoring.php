<?php

namespace App\Filament\Pages;

use App\Models\Course;
use App\Models\User;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;

class WorkLoadMonitoring extends Page
{
    protected string $view = 'filament.pages.work-load-monitoring';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ArrowTrendingUp;
    protected static ?string $navigationLabel = 'Beban Mental Belajar Mahasiswa';
    protected static ?int $navigationSort = 2;
    protected static ?string $title = 'Monitoring Beban Mental Belajar Mahasiswa';

    use HasFiltersForm;

    public function filtersForm(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        Select::make('year_period')
                            ->label('Tahun Ajaran')
                            ->options(array_combine(
                                range(date('Y') + 1, date('Y') - 10),
                                range(date('Y') + 1, date('Y') - 10)
                            ))
                            ->default(date('Y'))
                            ->searchable()
                            ->preload()
                            ->required()
                            ->afterStateUpdated(function (Set $set) {
                                $set('semester', null);
                                $set('course', null);
                            }),
                        Select::make('semester')
                            ->options(['ganjil' => 'Ganjil', 'genap' => 'Genap'])
                            ->required()
                            ->afterStateUpdated(function (Set $set) {
                                $set('course', null);
                            })->searchable()
                            ->preload(),
                        Select::make('course')
                            ->label('Mata Kuliah')
                            ->live()
                            ->searchable()
                            ->preload()
                            ->options(function (Get $get) {
                                return Auth::user()->role === 'dosen' ? Course::where('lecture_id', Auth::user()->id)->where('year_period', $get('year_period'))->where('semester', $get('semester'))->pluck('title', 'id') :  Course::pluck('name', 'id');
                            }),
                        // ...
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
            ]);
    }

    protected function getFooterWidgets(): array
    {
        return [
            // MonitorProgressPeserta::class,
            // ValidasiPembelajaran::class,
            // DaftarAktivitasPeserta::class,

        ];
    }
}
