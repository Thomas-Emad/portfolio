<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ProjectInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            ImageEntry::make('mockup_image'),
            TextEntry::make('name'),
            TextEntry::make('start_date')->date(),
            TextEntry::make('end_date')->date()->placeholder('Ongoing'),
            TextEntry::make('description')->columnSpanFull(),
            TextEntry::make('tools.name')->badge(),
            TextEntry::make('link')->url(fn($record) => $record->link),
            TextEntry::make('github_link')->url(fn($record) => $record->github_link),
        ]);
    }
}
