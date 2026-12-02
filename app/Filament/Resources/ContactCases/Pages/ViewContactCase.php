<?php

namespace App\Filament\Resources\ContactCases\Pages;

use App\Filament\Resources\ContactCases\ContactCaseResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewContactCase extends ViewRecord
{
    protected static string $resource = ContactCaseResource::class;
}
