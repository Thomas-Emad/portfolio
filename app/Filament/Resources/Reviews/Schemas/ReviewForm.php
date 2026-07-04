<?php

namespace App\Filament\Resources\Reviews\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('client_name')->required(),

            FileUpload::make('client_photo')
                ->image()
                ->directory('reviews/photos'),

            TextInput::make('client_company'),

            Textarea::make('review_text')
                ->required()
                ->rows(3)
                ->columnSpanFull(),

            Select::make('rating')
                ->options([
                    1 => '1',
                    2 => '2',
                    3 => '3',
                    4 => '4',
                    5 => '5',
                ]),
        ]);
    }
}
