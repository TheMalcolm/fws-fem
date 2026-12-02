<?php

namespace App\Filament\Resources\ReferenceProjects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ReferenceProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Reference Project Details')
                    ->components([
                        TextInput::make('title')
                            ->label('Project title')
                            ->required(),
                        DatePicker::make('completed_at')
                            ->label('Completion date')
                            ->required(),
                        FileUpload::make('image_path')
                            ->label('Project Image')
                            ->image()
                            ->required(),
                        Toggle::make('is_active')
                            ->label('Is Active')
                            ->default(true),
                    ]),
            ]);
    }
}
