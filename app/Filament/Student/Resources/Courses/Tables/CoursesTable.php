<?php

namespace App\Filament\Student\Resources\Courses\Tables;

use Faker\Core\Color;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class CoursesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $user = Auth::user();
                if ($user->role === 'mahasiswa') {
                    $query->whereHas('members.student', function (Builder $q) use ($user) {
                        $q->where('student_id', $user->id);
                    })->where('status', 'aktif');
                }
            })
            ->columns([
                TextColumn::make('lecture.name')
                    ->label('Dosen')
                    ->sortable(),
                TextColumn::make('title')
                    ->label('Mata Kuliah')
                    ->searchable(),
                TextColumn::make('year_period')
                    ->label('Periode TA'),
                TextColumn::make('semester')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'ganjil' => 'success',
                        'genap' => 'info',
                    }),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'aktif' => 'success',
                        'selesai' => 'danger',
                    }),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
