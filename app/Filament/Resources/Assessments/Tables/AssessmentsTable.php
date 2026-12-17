<?php

namespace App\Filament\Resources\Assessments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Auth;

class AssessmentsTable
{
    // WAJIB: Memberi tahu Filament untuk menggunakan kolom 'code' sebagai pengganti 'id' di URL
    protected static ?string $recordRouteKeyName = 'code';


    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $user = Auth::user();
                if ($user->role === 'dosen') {
                    $query->whereHas('member.course.lecture', function (Builder $q) use ($user) {
                        $q->where('lecture_id', $user->id);
                    });
                }
            })
            ->columns([
                TextColumn::make('code')
                    ->label('kode')
                    ->sortable(),
                TextColumn::make('member.course.title')
                    ->label('Mata Kuliah')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('purpose')
                    ->searchable()
                    ->label('Tujuan Penilaian')
                    ->searchable(),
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
