<?php

namespace App\Filament\Resources\Reviews\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ReviewInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            ImageEntry::make('client_photo')->circular(),
            TextEntry::make('client_name'),
            TextEntry::make('client_company'),
            TextEntry::make('review_text')->columnSpanFull(),
            TextEntry::make('rating')->badge(),
        ]);
    }
}
