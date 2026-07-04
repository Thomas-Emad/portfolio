<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->required()
                ->maxLength(255),

            DatePicker::make('start_date')
                ->required(),

            DatePicker::make('end_date')
                ->nullable()
                ->helperText('Leave empty if project is ongoing'),

            Textarea::make('description')
                ->required()
                ->rows(4)
                ->columnSpanFull(),

            FileUpload::make('mockup_image')
                ->image()
                ->directory('projects/mockups'),

            FileUpload::make('photo')
                ->image()
                ->directory('projects/photos'),

            TextInput::make('link')
                ->url()
                ->label('Live Link'),

            TextInput::make('github_link')
                ->url()
                ->label('GitHub Link'),

            Toggle::make('featured')
                ->label('Show as Featured'),

            Select::make('tools')
                ->relationship('tools', 'name')
                ->multiple()
                ->preload()
                ->searchable()
                ->columnSpanFull(),
        ]);
    }
}
