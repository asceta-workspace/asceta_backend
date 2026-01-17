<?php

namespace App\Filament\Resources\Events\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                    TextColumn::make('title')
                        ->searchable(),
                    TextColumn::make('event_date')
                        ->dateTime()
                        ->sortable(),
                    TextColumn::make('location')
                        ->searchable(),
                    ImageColumn::make('image_url'),
                    TextColumn::make('created_at')
                        ->dateTime()
                        ->sortable(),
                ])
            ->filters([
                    Filter::make('event_date')
                        ->form([
                                DatePicker::make('date_from'),
                                DatePicker::make('date_until'),
                            ])
                        ->query(function (Builder $query, array $data): Builder {
                            return $query
                                ->when(
                                    $data['date_from'],
                                    fn(Builder $query, $date): Builder => $query->whereDate('event_date', '>=', $date),
                                )
                                ->when(
                                    $data['date_until'],
                                    fn(Builder $query, $date): Builder => $query->whereDate('event_date', '<=', $date),
                                );
                        }),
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
