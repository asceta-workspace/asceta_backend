<?php

namespace App\Filament\Resources\Pde\Tables;

use App\Filament\Resources\Pde\Actions\DownloadPdeApplications;
use App\Mail\ApplicationStatusEmail;
use App\Models\PdeApplication;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;

class PdeApplicationsTable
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
                    ->label('Full Name')
                    ->searchable(['surname', 'first_name', 'other_names']),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('phone_number')
                    ->searchable(),
                TextColumn::make('highest_qualification')
                    ->label('Qualification')
                    ->formatStateUsing(fn (string $state): string => PdeApplication::qualificationOptions()[$state] ?? $state)
                    ->badge(),
                TextColumn::make('course_of_study')
                    ->label('Course of Study')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('applicant_category')
                    ->label('Category')
                    ->formatStateUsing(fn (string $state): string => PdeApplication::applicantCategoryOptions()[$state] ?? $state)
                    ->toggleable(),
                TextColumn::make('study_mode')
                    ->label('Study Mode')
                    ->formatStateUsing(fn (string $state): string => PdeApplication::studyModeOptions()[$state] ?? $state)
                    ->toggleable(),
                TextColumn::make('state_of_origin')
                    ->searchable()
                    ->toggleable(),
                SelectColumn::make('application_status')
                    ->label('Status')
                    ->options(PdeApplication::statusOptions())
                    ->selectablePlaceholder(false)
                    ->afterStateUpdated(function (PdeApplication $record): void {
                        if (in_array($record->application_status, ['under_review', 'shortlisted', 'approved', 'rejected'], true)) {
                            $record->forceFill(['reviewed_at' => now()])->saveQuietly();
                        }
                    }),
                IconColumn::make('paid')
                    ->label('Paid')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Submitted')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                TernaryFilter::make('paid')
                    ->label('Payment status'),
                SelectFilter::make('application_status')
                    ->label('Status')
                    ->options(PdeApplication::statusOptions()),
                SelectFilter::make('highest_qualification')
                    ->label('Qualification')
                    ->options(PdeApplication::qualificationOptions()),
                SelectFilter::make('applicant_category')
                    ->label('Category')
                    ->options(PdeApplication::applicantCategoryOptions()),
                SelectFilter::make('study_mode')
                    ->label('Study Mode')
                    ->options(PdeApplication::studyModeOptions()),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('download')
                    ->label('Download')
                    ->icon(Heroicon::OutlinedArrowDownTray)
                    ->color('gray')
                    ->action(fn (PdeApplication $record) => DownloadPdeApplications::single($record)),
                Action::make('emailApplicant')
                    ->label('Email applicant')
                    ->icon(Heroicon::OutlinedEnvelope)
                    ->action(function (PdeApplication $record): void {
                        Mail::to($record->email)->send(new ApplicationStatusEmail(
                            fullName: $record->full_name,
                            applicationId: $record->application_id,
                            statusLabel: PdeApplication::statusOptions()[$record->application_status] ?? $record->application_status,
                        ));
                    }),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('setStatus')
                        ->label('Change status')
                        ->icon(Heroicon::OutlinedArrowPath)
                        ->form([
                            Select::make('application_status')
                                ->label('New status')
                                ->options(PdeApplication::statusOptions())
                                ->required(),
                        ])
                        ->action(function (Collection $records, array $data): void {
                            $status = $data['application_status'];

                            $records->each(function (PdeApplication $record) use ($status): void {
                                $record->application_status = $status;

                                if (in_array($status, ['under_review', 'shortlisted', 'approved', 'rejected'], true)) {
                                    $record->reviewed_at = now();
                                }

                                $record->save();
                            });
                        })
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('emailApplicants')
                        ->label('Email applicants')
                        ->icon(Heroicon::OutlinedEnvelope)
                        ->requiresConfirmation()
                        ->action(function (Collection $records): void {
                            $records->each(function (PdeApplication $record): void {
                                if (empty($record->email)) {
                                    return;
                                }
                                try {
                                    Mail::to($record->email)->send(new ApplicationStatusEmail(
                                        fullName: $record->full_name,
                                        applicationId: $record->application_id,
                                        statusLabel: PdeApplication::statusOptions()[$record->application_status] ?? $record->application_status,
                                    ));
                                } catch (\Throwable $e) {
                                    report($e);
                                }
                            });
                        })
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('downloadCsv')
                        ->label('Download selected (CSV)')
                        ->icon(Heroicon::OutlinedArrowDownTray)
                        ->color('gray')
                        ->deselectRecordsAfterCompletion()
                        ->action(fn (Collection $records) => DownloadPdeApplications::csv(
                            $records,
                            'pde-applications-' . now()->format('Y-m-d-His') . '.csv'
                        )),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
