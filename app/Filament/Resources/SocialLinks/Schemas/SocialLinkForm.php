<?php

namespace App\Filament\Resources\SocialLinks\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SocialLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('platform_name')->required(),

            FileUpload::make('icon')
                ->image()
                ->directory('social/icons')
                ->required(),

            TextInput::make('url')->url()->required(),
        ]);
    }
}
