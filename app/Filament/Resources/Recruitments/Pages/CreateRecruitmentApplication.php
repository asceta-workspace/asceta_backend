<?php

namespace App\Filament\Resources\Recruitments\Pages;

use App\Filament\Resources\Recruitments\RecruitmentApplicationResource;
use App\Mail\RecruitmentApplicationReceivedEmail;
use App\Models\RecruitmentApplication;
use App\Support\RecruitmentApplicationId;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

class CreateRecruitmentApplication extends CreateRecord
{
    protected static string $resource = RecruitmentApplicationResource::class;

    /** Whether the applicant should receive the confirmation email. */
    protected bool $sendConfirmation = false;

    /**
     * The reference is generated from the category/year sequence instead of
     * the (disabled, non-dehydrated) Application ID field on the form.
     */
    protected function handleRecordCreation(array $data): RecruitmentApplication
    {
        $this->sendConfirmation = (bool) ($data['send_confirmation_email'] ?? false);
        unset($data['send_confirmation_email']);

        $staffCategory = $data['staff_category'] ?? 'academic';

        return RecruitmentApplicationId::create($data, $staffCategory);
    }

    protected function afterCreate(): void
    {
        if (! $this->sendConfirmation || ! $this->record->email) {
            return;
        }

        try {
            Mail::to($this->record->email)->send(new RecruitmentApplicationReceivedEmail(
                applicantName: $this->record->full_name,
                applicationNumber: $this->record->application_id,
                jobTitle: $this->record->position_applied ?? '-',
                department: $this->record->department_or_school ?? '-',
                applicationDate: $this->record->created_at->format('F j, Y'),
            ));

            $this->record->forceFill(['confirmation_email_sent_at' => now()])->saveQuietly();

            Notification::make()
                ->title('Confirmation email sent')
                ->success()
                ->send();
        } catch (\Throwable $e) {
            report($e);

            Notification::make()
                ->title('Application saved, but the confirmation email could not be sent')
                ->body('It will be picked up by the email drip.')
                ->warning()
                ->send();
        }
    }
}
