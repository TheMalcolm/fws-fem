<?php

namespace App\Filament\Resources\ReferenceProjects;

use App\Filament\Resources\ReferenceProjects\Pages\CreateReferenceProject;
use App\Filament\Resources\ReferenceProjects\Pages\EditReferenceProject;
use App\Filament\Resources\ReferenceProjects\Pages\ListReferenceProjects;
use App\Filament\Resources\ReferenceProjects\Schemas\ReferenceProjectForm;
use App\Filament\Resources\ReferenceProjects\Tables\ReferenceProjectsTable;
use App\Models\ReferenceProject;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ReferenceProjectResource extends Resource
{
    protected static ?string $model = ReferenceProject::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static ?string $recordTitleAttribute = 'ReferenceProject';

    public static function form(Schema $schema): Schema
    {
        return ReferenceProjectForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ReferenceProjectsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListReferenceProjects::route('/'),
            'create' => CreateReferenceProject::route('/create'),
            'edit' => EditReferenceProject::route('/{record}/edit'),
        ];
    }
}
