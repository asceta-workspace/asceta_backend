<?php

namespace App\Filament\Resources\CsitmApplies\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CsitmAppliesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('application_id')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('full_name')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('phone_number')
                    ->searchable(),
                TextColumn::make('course')
                    ->badge()
                    ->searchable(),
                TextColumn::make('state_of_origin')
                    ->searchable(),
                TextColumn::make('application_status')
                    ->label('Status')
                    ->badge(),
                IconColumn::make('paid')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('course')
                    ->options([
                        'Information Technology and Systems Management' => 'Information Technology and Systems Management',
                        'Cybersecurity and Digital Safety' => 'Cybersecurity and Digital Safety',
                    ]),
                SelectFilter::make('application_status')
                    ->options(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected']),
                TernaryFilter::make('paid'),
            ])
            ->recordActions([
                ViewAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([]);
    }
}
