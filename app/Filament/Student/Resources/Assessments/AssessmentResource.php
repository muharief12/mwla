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
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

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

    // Properti ini digunakan agar Filament membaca kolom 'code' sebagai kunci rute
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

    public static function getEloquentQuery(): Builder
    {
        $user = Auth::user();
        $query = parent::getEloquentQuery()->with(['member.course.lecture', 'member.student']);

        if ($user?->role === 'dosen') {
            return $query->whereHas('member.course.lecture', function ($q) use ($user) {
                return $q->where('lecture_id', $user->id);
            });
        } elseif ($user?->role === 'mahasiswa') {
            return $query->whereHas('member.student', function ($q) use ($user) {
                return $q->where('student_id', $user->id);
            });
        } elseif ($user?->role === 'kaprodi') {
            return $query;
        }

        // Keamanan utk role diluar array yg telah ditentukan agar tidak bisa akses data sembarangan
        return $query->whereRaw('1 = 0');
    }
}
