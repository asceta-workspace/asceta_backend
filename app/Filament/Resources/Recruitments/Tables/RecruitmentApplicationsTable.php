<?php

namespace App\Filament\Resources\Recruitments\Tables;

use App\Filament\Resources\Recruitments\Actions\DownloadRecruitmentApplications;
use App\Models\RecruitmentApplication;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

class RecruitmentApplicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('application_id')
                    ->label('Application ID')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('full_name')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('phone_number')
                    ->searchable(),
                TextColumn::make('staff_category')
                    ->badge(),
                TextColumn::make('position_applied')
                    ->label('Position')
                    ->searchable(),
                TextColumn::make('salary_scale')
                    ->label('Scale')
                    ->toggleable(),
                TextColumn::make('department_or_school')
                    ->label('Department / School')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('employment_type')
                    ->toggleable(),
                TextColumn::make('state_of_origin')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('application_status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'gray',
                        'shortlisted' => 'info',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')
                    ->label('Submitted')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('staff_category')
                    ->options([
                        'academic' => 'Academic',
                        'non_academic' => 'Non-Academic',
                        'ad_hoc' => 'Ad-Hoc / Temporary',
                    ]),
                SelectFilter::make('employment_type')
                    ->options([
                        'full_time' => 'Full-Time',
                        'part_time' => 'Part-Time',
                        'contract' => 'Contract',
                    ]),
                SelectFilter::make('application_status')
                    ->options([
                        'pending' => 'Pending',
                        'shortlisted' => 'Shortlisted',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('download')
                    ->label('Download')
                    ->icon(Heroicon::OutlinedArrowDownTray)
                    ->color('gray')
                    ->action(fn (RecruitmentApplication $record) => DownloadRecruitmentApplications::single($record)),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('downloadCsv')
                        ->label('Download selected (CSV)')
                        ->icon(Heroicon::OutlinedArrowDownTray)
                        ->color('gray')
                        ->deselectRecordsAfterCompletion()
                        ->action(fn (Collection $records) => DownloadRecruitmentApplications::csv(
                            $records,
                            'recruitment-applications-' . now()->format('Y-m-d-His') . '.csv'
                        )),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
