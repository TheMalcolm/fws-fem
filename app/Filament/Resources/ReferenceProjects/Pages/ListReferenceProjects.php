<?php

namespace App\Filament\Resources\ReferenceProjects\Pages;

use App\Filament\Resources\ReferenceProjects\ReferenceProjectResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListReferenceProjects extends ListRecords
{
    protected static string $resource = ReferenceProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
