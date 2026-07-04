<?php

namespace App\Filament\Resources\SocialLinks\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class SocialLinkInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            ImageEntry::make('icon'),
            TextEntry::make('platform_name'),
            TextEntry::make('url'),
        ]);
    }
}
