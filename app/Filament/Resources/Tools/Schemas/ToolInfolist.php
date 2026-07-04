<?php

namespace App\Filament\Resources\Tools\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ToolInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            ImageEntry::make('icon'),
            TextEntry::make('name'),
            TextEntry::make('category'),
        ]);
    }
}
