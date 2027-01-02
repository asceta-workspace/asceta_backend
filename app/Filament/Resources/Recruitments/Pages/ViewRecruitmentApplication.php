<?php

namespace App\Filament\Resources\Recruitments\Pages;

use App\Filament\Resources\Recruitments\Actions\DownloadRecruitmentApplications;
use App\Filament\Resources\Recruitments\RecruitmentApplicationResource;
use App\Models\RecruitmentApplication;
use App\Support\CbtInvitation;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ViewRecruitmentApplication extends ViewRecord
{
    protected static string $resource = RecruitmentApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('setStatus')
                ->label('Set status')
                ->icon(Heroicon::OutlinedArrowPath)
                ->form([
                    Select::make('application_status')
                        ->label('Status')
                        ->options(RecruitmentApplication::statusOptions())
                        ->required(),
                    Textarea::make('admin_remarks')
                        ->label('Admin remarks')
                        ->rows(3),
                ])
                ->fillForm(fn () => [
                    'application_status' => $this->getRecord()->application_status,
                    'admin_remarks' => $this->getRecord()->admin_remarks,
                ])
                ->action(function (array $data): void {
                    $record = $this->getRecord();
                    $status = $data['application_status'];

                    $record->application_status = $status;
                    $record->admin_remarks = $data['admin_remarks'] ?? null;

                    if (in_array($status, ['under_review', 'shortlisted', 'approved', 'rejected'], true)) {
                        $record->reviewed_at = now();
                    }

                    $record->save();

                    Notification::make()
                        ->title('Status updated')
                        ->success()
                        ->send();
                }),
                Action::make('resendCbtInvitation')
                    ->label('Resend CBT invitation')
                    ->icon(Heroicon::OutlinedPaperAirplane)
                    ->visible(fn (): bool => $this->getRecord()->application_status === 'shortlisted'
                        && filled($this->getRecord()->email))
                    ->requiresConfirmation()
                    ->modalHeading('Resend CBT invitation')
                    ->modalDescription(fn (): string => "Send the CBT examination invitation to {$this->getRecord()->full_name} ({$this->getRecord()->email}) again?")
                    ->modalSubmitActionLabel('Send invitation')
                    ->action(function (): void {
                        $record = $this->getRecord();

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
            Action::make('downloadRecord')
                ->label('Download application (CSV)')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->action(fn () => DownloadRecruitmentApplications::single($this->getRecord())),
            Action::make('downloadCv')
                ->label('CV')
                ->icon(Heroicon::OutlinedDocumentArrowDown)
                ->color('gray')
                ->visible(fn () => filled($this->getRecord()->cv_path))
                ->action(fn () => Storage::disk('public')->download($this->getRecord()->cv_path)),
            Action::make('downloadCredentials')
                ->label('Credentials')
                ->icon(Heroicon::OutlinedDocumentArrowDown)
                ->color('gray')
                ->visible(fn () => filled($this->getRecord()->credentials_path))
                ->action(fn () => Storage::disk('public')->download($this->getRecord()->credentials_path)),
            Action::make('downloadId')
                ->label('ID document')
                ->icon(Heroicon::OutlinedDocumentArrowDown)
                ->color('gray')
                ->visible(fn () => filled($this->getRecord()->id_document_path))
                ->action(fn () => Storage::disk('public')->download($this->getRecord()->id_document_path)),
            Action::make('downloadPhoto')
                ->label('Passport photo')
                ->icon(Heroicon::OutlinedPhoto)
                ->color('gray')
                ->visible(fn () => filled($this->getRecord()->passport_photo_path))
                ->action(fn () => Storage::disk('public')->download($this->getRecord()->passport_photo_path)),
            EditAction::make(),
            DeleteAction::make(),
        ];
    }
}
