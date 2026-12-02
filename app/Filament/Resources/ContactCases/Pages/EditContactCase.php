<?php

namespace App\Filament\Resources\ContactCases\Pages;

use App\Filament\Resources\ContactCases\ContactCaseResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditContactCase extends EditRecord
{
    protected static string $resource = ContactCaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
