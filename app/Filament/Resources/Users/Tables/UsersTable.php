<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                    TextColumn::make('first_name')
                        ->searchable(),
                    TextColumn::make('last_name')
                        ->searchable(),
                    TextColumn::make('email')
                        ->label('Email address')
                        ->searchable(),
                    TextColumn::make('role')
                        ->badge(),
                    TextColumn::make('department')
                        ->searchable(),
                    IconColumn::make('is_active')
                        ->boolean(),
                    TextColumn::make('created_at')
                        ->dateTime()
                        ->sortable(),
                ])
            ->filters([
                    SelectFilter::make('role')
                        ->options(['student' => 'Student', 'lecturer' => 'Lecturer', 'admin' => 'Admin']),
                    SelectFilter::make('department'),
                    TernaryFilter::make('is_active'),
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
