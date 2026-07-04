<?php

namespace App\Filament\Resources\Projects\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('mockup_image'),
                TextColumn::make('name')->searchable(),
                TextColumn::make('start_date')->date(),
                TextColumn::make('end_date')->date()->placeholder('Ongoing'),
                IconColumn::make('featured')->boolean(),
                TextColumn::make('tools.name')->badge(),
            ])
            ->filters([
                TernaryFilter::make('featured'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
