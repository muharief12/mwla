<?php

namespace App\Filament\Student\Resources\Assessments;

use App\Filament\Student\Resources\Assessments\Pages\CreateAssessment;
use App\Filament\Student\Resources\Assessments\Pages\EditAssessment;
use App\Filament\Student\Resources\Assessments\Pages\ListAssessments;
use App\Filament\Student\Resources\Assessments\Pages\ViewAssessment;
use App\Filament\Student\Resources\Assessments\Schemas\AssessmentForm;
use App\Filament\Student\Resources\Assessments\Schemas\AssessmentInfolist;
use App\Filament\Student\Resources\Assessments\Tables\AssessmentsTable;
use App\Models\Assessment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AssessmentResource extends Resource
{
    protected static ?string $model = Assessment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    public static function form(Schema $schema): Schema
    {
        return AssessmentForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AssessmentInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AssessmentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    // Tambahkan properti ini agar Filament membaca kolom 'code' sebagai kunci rute
    protected static ?string $recordRouteKeyName = 'code';

    public static function getPages(): array
    {
        return [
            'index' => ListAssessments::route('/'),
            'create' => CreateAssessment::route('/create'),
            'view' => ViewAssessment::route('/{record}'),
            'edit' => EditAssessment::route('/{record}/edit'),
        ];
    }
}
