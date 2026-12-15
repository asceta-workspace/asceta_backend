<?php

namespace App\Filament\Pages;

use App\Mail\ShortlistedApplicantEmail;
use App\Models\RecruitmentApplication;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;

class ShortlistApplicants extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $navigationLabel = 'Shortlist & Email';

    protected static ?string $title = 'Shortlist & Email Applicants';

    protected static ?string $slug = 'shortlist-applicants';

    protected static ?int $navigationSort = 3;

    protected string $view = 'filament.pages.shortlist-applicants';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                RecruitmentApplication::query()
                    ->where('application_status', 'shortlisted')
                    ->latest('created_at')
            )
            ->columns([
                TextColumn::make('application_id')
                    ->label('Application ID')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('full_name')
                    ->label('Applicant')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('position_applied')
                    ->label('Position')
                    ->searchable(),
                TextColumn::make('department_or_school')
                    ->label('Department / School')
                    ->placeholder('-'),
                TextColumn::make('created_at')
                    ->label('Submitted')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('position_applied')
                    ->label('Position')
                    ->options(fn (): array => RecruitmentApplication::query()
                        ->where('application_status', 'shortlisted')
                        ->distinct()
                        ->orderBy('position_applied')
                        ->pluck('position_applied', 'position_applied')
                        ->all()),
            ])
            ->actions([
                Action::make('emailShortlisted')
                    ->label('Email applicant')
                    ->icon(Heroicon::OutlinedEnvelope)
                    ->form([
                        Textarea::make('message')
                            ->label('Additional message (optional)')
                            ->rows(4)
                            ->placeholder('Add interview or screening information for this applicant.'),
                    ])
                    ->action(function (RecruitmentApplication $record, array $data): void {
                        $this->sendShortlistEmail($record, $data['message'] ?? null);

                        Notification::make()
                            ->title('Shortlist email sent')
                            ->body("Sent to {$record->full_name} <{$record->email}>.")
                            ->success()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('emailShortlistedApplicants')
                        ->label('Email selected applicants')
                        ->icon(Heroicon::OutlinedEnvelope)
                        ->requiresConfirmation()
                        ->modalHeading('Email shortlisted applicants')
                        ->modalDescription('This will send the shortlist notification email to every selected applicant.')
                        ->form([
                            Textarea::make('message')
                                ->label('Additional message (optional)')
                                ->rows(4)
                                ->placeholder('Add the next-stage instructions for shortlisted applicants.'),
                        ])
                        ->action(function (Collection $records, array $data): void {
                            $sent = 0;
                            $failed = 0;

                            $records->each(function (RecruitmentApplication $record) use ($data, &$sent, &$failed): void {
                                if (empty($record->email)) {
                                    $failed++;
                                    return;
                                }

                                try {
                                    $this->sendShortlistEmail($record, $data['message'] ?? null);
                                    $sent++;
                                } catch (\Throwable $e) {
                                    report($e);
                                    $failed++;
                                }
                            });

                            Notification::make()
                                ->title('Shortlist emails processed')
                                ->body("Sent: {$sent}. Failed: {$failed}.")
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                ]),
            ])
            ->paginated([10, 25, 50, 100]);
    }

    protected function sendShortlistEmail(RecruitmentApplication $applicant, ?string $message): void
    {
        Mail::to($applicant->email)->send(new ShortlistedApplicantEmail(
            fullName: $applicant->full_name,
            applicationId: $applicant->application_id,
            positionApplied: $applicant->position_applied,
            department: $applicant->department_or_school,
            message: $message ?: null,
        ));
    }
}
