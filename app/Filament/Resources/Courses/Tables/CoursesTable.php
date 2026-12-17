<?php

namespace App\Filament\Resources\Courses\Tables;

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
                if ($user->role === 'dosen') {
                    $query->whereHas('lecture', function (Builder $q) use ($user) {
                        $q->where('lecture_id', $user->id);
                    });
                }
            })
            ->columns([
                TextColumn::make('lecture.name')
                    ->label('Nama Dosen')
                    ->sortable(),
                TextColumn::make('title')
                    ->label('Mata kuliah')
                    ->searchable(),
                TextColumn::make('year_period')
                    ->label('Periode TA'),
                TextColumn::make('semester')
                    ->badge()
                    ->color(fn(string $state) => match ($state) {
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
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
