<?php

namespace App\Filament\Resources\Payments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('amount')
                    ->numeric()
                    ->money('NGN')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'success' => 'success',
                        'failed' => 'danger',
                        'pending' => 'warning',
                        default => 'gray',
                    })
                    ->searchable(),
                TextColumn::make('customer_email')
                    ->searchable(),
                TextColumn::make('paymentable_type')
                    ->label('Application Type')
                    ->formatStateUsing(fn($state) => match ($state) {
                        'App\\Models\\AccadApply' => 'Accad',
                        'App\\Models\\NceForm' => 'NCE',
                        'App\\Models\\AdmissionForm' => 'Admission',
                        default => $state,
                    })
                    ->searchable(),
                TextColumn::make('paymentable_id')
                    ->label('App ID')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('txn_ref')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('transaction_date')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('merchant_code')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('response_code')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('response_description')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('paymentable_type')
                    ->label('Application Type')
                    ->options([
                        'App\\Models\\AccadApply' => 'Accad',
                        'App\\Models\\NceForm' => 'NCE',
                        'App\\Models\\AdmissionForm' => 'Admission',
                    ]),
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
