<?php

namespace App\Filament\Resources\ContactCases;

use App\Filament\Resources\ContactCases\Pages\CreateContactCase;
use App\Filament\Resources\ContactCases\Pages\EditContactCase;
use App\Filament\Resources\ContactCases\Pages\ListContactCases;
use App\Filament\Resources\ContactCases\Pages\ViewContactCase;
use App\Filament\Resources\ContactCases\Schemas\ContactCaseForm;
use App\Filament\Resources\ContactCases\Schemas\ContactCaseInfolist;
use App\Filament\Resources\ContactCases\Tables\ContactCasesTable;
use App\Models\ContactCase;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Override;

class ContactCaseResource extends Resource
{
    protected static ?string $model = ContactCase::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static ?string $recordTitleAttribute = 'ContactCase';

    public static function form(Schema $schema): Schema
    {
        return ContactCaseForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ContactCaseInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ContactCasesTable::configure($table);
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
            'index' => ListContactCases::route('/'),
            'view' => ViewContactCase::route('/{record}'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    #[Override]
    public static function canEdit(Model $record): bool
    {
        return false;
    }
}
