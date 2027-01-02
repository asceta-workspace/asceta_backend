<?php

namespace App\Filament\Resources\Recruitments\Tables;

use App\Filament\Resources\Recruitments\Actions\DownloadRecruitmentApplications;
use App\Mail\ApplicationStatusEmail;
use App\Models\RecruitmentApplication;
use App\Support\CbtInvitation;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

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
                SelectColumn::make('application_status')
                    ->label('Status')
                    ->options(RecruitmentApplication::statusOptions())
                    ->selectablePlaceholder(false)
                    ->afterStateUpdated(function (RecruitmentApplication $record): void {
                        // Stamp the review time the first time a human moves it on.
                        if (in_array($record->application_status, ['under_review', 'shortlisted', 'approved', 'rejected'], true)) {
                            $record->forceFill(['reviewed_at' => now()])->saveQuietly();
                        }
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
                    ->label('Status')
                    ->options(RecruitmentApplication::statusOptions()),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('download')
                    ->label('Download')
                    ->icon(Heroicon::OutlinedArrowDownTray)
                    ->color('gray')
                    ->action(fn (RecruitmentApplication $record) => DownloadRecruitmentApplications::single($record)),
                Action::make('emailApplicant')
                    ->label('Email applicant')
                    ->icon(Heroicon::OutlinedEnvelope)
                    ->action(function (RecruitmentApplication $record): void {
                        try {
                            Mail::to($record->email)->send(new ApplicationStatusEmail(
                                fullName: $record->full_name,
                                applicationId: $record->application_id,
                                statusLabel: RecruitmentApplication::statusOptions()[$record->application_status] ?? $record->application_status,
                            ));
                            Notification::make()
                                ->title('Status email sent')
                                ->body("Emailed {$record->email}.")
                                ->success()
                                ->send();
                        } catch (\Throwable $e) {
                            report($e);
                            Notification::make()
                                ->title('Email could not be sent')
                                ->body(Str::limit($e->getMessage(), 200))
                                ->danger()
                                ->send();
                        }
                    }),
                Action::make('resendCbtInvitation')
                    ->label('Resend CBT invitation')
                    ->icon(Heroicon::OutlinedPaperAirplane)
                    ->visible(fn (RecruitmentApplication $record): bool => $record->application_status === 'shortlisted' && filled($record->email))
                    ->requiresConfirmation()
                    ->modalHeading('Resend CBT invitation')
                    ->modalDescription(fn (RecruitmentApplication $record): string => "Send the CBT examination invitation to {$record->full_name} ({$record->email}) again?")
                    ->modalSubmitActionLabel('Send invitation')
                    ->action(function (RecruitmentApplication $record): void {
                        try {
                            CbtInvitation::send($record);
                            Notification::make()
                                ->title('CBT invitation sent')
                                ->body("Emailed {$record->email}.")
                                ->success()
                                ->send();
                        } catch (\Throwable $e) {
                            report($e);
                            Notification::make()
                                ->title('CBT invitation could not be sent')
                                ->body(Str::limit($e->getMessage(), 200))
                                ->danger()
                                ->send();
                        }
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
                                ->options(RecruitmentApplication::statusOptions())
                                ->required(),
                        ])
                        ->action(function (Collection $records, array $data): void {
                            $status = $data['application_status'];

                            $records->each(function (RecruitmentApplication $record) use ($status): void {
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
                            $sent = 0;
                            $failed = 0;
                            $lastError = null;

                            $records->each(function (RecruitmentApplication $record) use (&$sent, &$failed, &$lastError): void {
                                if (empty($record->email)) {
                                    $failed++;

                                    return;
                                }
                                try {
                                    Mail::to($record->email)->send(new ApplicationStatusEmail(
                                        fullName: $record->full_name,
                                        applicationId: $record->application_id,
                                        statusLabel: RecruitmentApplication::statusOptions()[$record->application_status] ?? $record->application_status,
                                    ));
                                    $sent++;
                                } catch (\Throwable $e) {
                                    report($e);
                                    $failed++;
                                    $lastError = $e->getMessage();
                                }
                            });

                            if ($failed === 0) {
                                Notification::make()
                                    ->title("Sent {$sent} email" . ($sent === 1 ? '' : 's'))
                                    ->success()
                                    ->send();
                            } elseif ($sent === 0) {
                                Notification::make()
                                    ->title('No emails could be sent')
                                    ->body(Str::limit((string) $lastError, 200))
                                    ->danger()
                                    ->send();
                            } else {
                                Notification::make()
                                    ->title("Sent {$sent} of " . ($sent + $failed))
                                    ->body(Str::limit('Failed: ' . (string) $lastError, 200))
                                    ->warning()
                                    ->send();
                            }
                        })
                        ->deselectRecordsAfterCompletion(),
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
