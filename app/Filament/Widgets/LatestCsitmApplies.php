<?php

namespace App\Filament\Widgets;

use App\Models\CsitmApply;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestCsitmApplies extends TableWidget
{
    use HasWidgetShield;

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(CsitmApply::query()->latest()->take(5))
            ->columns([
                Tables\Columns\TextColumn::make('full_name')->label('Name'),
                Tables\Columns\TextColumn::make('email'),
                Tables\Columns\TextColumn::make('course')
                    ->badge(),
                Tables\Columns\TextColumn::make('application_status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'gray',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->label('Submitted At'),
            ])
            ->paginated(false);
    }
}
