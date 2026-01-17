<?php

namespace App\Filament\Resources\News\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class NewsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                    TextColumn::make('title')
                        ->searchable(),
                    ImageColumn::make('image_url'),
                    TextColumn::make('category')
                        ->searchable(),
                    TextColumn::make('status')
                        ->badge(),
                    TextColumn::make('publish_date')
                        ->dateTime()
                        ->sortable(),
                    TextColumn::make('author.first_name')
                        ->label('Author')
                        ->searchable(),
                    TextColumn::make('created_at')
                        ->dateTime()
                        ->sortable(),
                ])
            ->filters([
                    SelectFilter::make('status')
                        ->options(['draft' => 'Draft', 'published' => 'Published']),
                ])
            ->recordActions([
                    EditAction::make(),
                ])
            ->toolbarActions([
                    BulkActionGroup::make([
                        DeleteBulkAction::make(),
                    ]),
                ]);
    }
}
