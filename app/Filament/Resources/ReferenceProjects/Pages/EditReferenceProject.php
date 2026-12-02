<?php

namespace App\Filament\Resources\ReferenceProjects\Pages;

use App\Filament\Resources\ReferenceProjects\ReferenceProjectResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditReferenceProject extends EditRecord
{
    protected static string $resource = ReferenceProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
