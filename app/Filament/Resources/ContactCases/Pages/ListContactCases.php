<?php

namespace App\Filament\Resources\ContactCases\Pages;

use App\Filament\Resources\ContactCases\ContactCaseResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListContactCases extends ListRecords
{
    protected static string $resource = ContactCaseResource::class;
}
