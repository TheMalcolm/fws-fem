<?php

namespace App\Filament\Resources\HeroImages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HeroImageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Hero Image Details')
                    ->schema([
                        TextInput::make('display_name')
                            ->label('Display Name')
                            ->hint('This name is for internal use only and will not be displayed on the website.')
                            ->required(),
                        TextInput::make('heading')
                            ->label('Heading')
                            ->required(),
                        TextInput::make('subheading')
                            ->label('Subheading')
                            ->required(),
                        Grid::make(['default' => 2])
                            ->schema([
                                FileUpload::make('desktop_image_path')
                                    ->label('Desktop Image Path')
                                    ->image()
                                    ->required(),
                                FileUpload::make('mobile_image_path')
                                    ->label('Mobile Image Path')
                                    ->image()
                                    ->required(),
                            ]),
                        Toggle::make('is_active')
                            ->label('Active')
                            ->hint('Only one hero image can be active at a time. Activating this image will deactivate any other active hero images.')
                            ->required(),
                        Repeater::make('cta_buttons')
                            ->label('CTA Buttons')
                            ->addActionLabel('New CTA button')
                            ->schema([
                                TextInput::make('text')
                                    ->label('Button Text')
                                    ->required(),
                                TextInput::make('url')
                                    ->label('Button URL')
                                    ->url()
                                    ->required(),
                                Select::make('style')
                                    ->label('Button Style')
                                    ->options([
                                        'primary' => 'Light',
                                        'secondary' => 'Dark',
                                    ])
                                    ->required(),
                            ])
                            ->minItems(1)
                            ->required(),
                    ]),
            ]);
    }
}
