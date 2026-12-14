<?php

namespace Tests\Feature;

use App\Mail\ApplicationReceivedEmail;
use App\Mail\RecruitmentApplicationReceivedEmail;
use App\Models\PdeApplication;
use App\Models\RecruitmentApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SendMissingApplicationConfirmationsTest extends TestCase
{
    use RefreshDatabase;

    protected function recruitmentApplication(array $overrides = []): RecruitmentApplication
    {
        return RecruitmentApplication::create(array_merge([
            'application_id' => 'REC/2026/00001',
            'surname' => 'Doe',
            'full_name' => 'John Doe',
            'sex' => 'male',
            'marital_status' => 'single',
            'date_of_birth' => '1990-05-01',
            'phone_number' => '08011111111',
            'email' => 'jdoe@example.com',
            'state_of_origin' => 'Enugu',
            'local_government_area' => 'Nsukka',
            'permanent_home_address' => '1 Test Road',
            'staff_category' => 'academic',
            'position_applied' => 'Lecturer II',
            'department_or_school' => 'Computer Science',
            'application_status' => 'submitted',
        ], $overrides));
    }

    protected function pdeApplication(array $overrides = []): PdeApplication
    {
        return PdeApplication::create(array_merge([
            'application_id' => 'PDE/2026/00001',
            'surname' => 'Doe',
            'first_name' => 'Jane',
            'sex' => 'female',
            'date_of_birth' => '1992-05-01',
            'phone_number' => '08022222222',
            'email' => 'jane@example.com',
            'marital_status' => 'single',
            'state_of_origin' => 'Abia',
            'local_government_area' => 'Arochukwu',
            'contact_address' => '1 Test Road',
            'next_of_kin_name' => 'Kin Doe',
            'next_of_kin_relationship' => 'Brother',
            'next_of_kin_phone' => '08033333333',
            'highest_qualification' => 'bachelor',
            'institution_attended' => 'Test University',
            'year_of_graduation' => '2015',
            'nysc_status' => 'completed',
            'applicant_category' => 'non_education_graduate',
            'study_mode' => 'blended',
            'course_of_study' => 'Education',
            'application_status' => 'submitted',
        ], $overrides));
    }

    public function test_it_sends_confirmations_only_to_applicants_without_a_timestamp(): void
    {
        Mail::fake();

        $missingRecruitment = $this->recruitmentApplication();
        $alreadySentRecruitment = $this->recruitmentApplication([
            'application_id' => 'REC/2026/00002',
            'email' => 'sent@example.com',
            'confirmation_email_sent_at' => now(),
        ]);
        $missingPde = $this->pdeApplication();

        $this->artisan('applications:send-missing-confirmations', ['--delay-ms' => 0])
            ->assertSuccessful();

        Mail::assertSent(RecruitmentApplicationReceivedEmail::class, function (RecruitmentApplicationReceivedEmail $mail) use ($missingRecruitment): bool {
            return $mail->applicantName === $missingRecruitment->full_name
                && $mail->applicationNumber === $missingRecruitment->application_id
                && $mail->jobTitle === $missingRecruitment->position_applied
            && count($mail->to) === 1
            && ($mail->to[0]['address'] ?? ($mail->to[0]->address ?? null)) === $missingRecruitment->email;
                
        });
        Mail::assertSent(ApplicationReceivedEmail::class, function (ApplicationReceivedEmail $mail) use ($missingPde): bool {
            return $mail->fullName === $missingPde->full_name
                && $mail->applicationId === $missingPde->application_id
                && count($mail->to) === 1
                && ($mail->to[0]["address"] ?? ($mail->to[0]->address ?? null)) === $missingPde->email;
        });
        Mail::assertNotSent(RecruitmentApplicationReceivedEmail::class, function (RecruitmentApplicationReceivedEmail $mail) use ($alreadySentRecruitment): bool {
            return count($mail->to) === 1 && ($mail->to[0]["address"] ?? ($mail->to[0]->address ?? null)) === $alreadySentRecruitment->email;
        });

        $this->assertNotNull($missingRecruitment->refresh()->confirmation_email_sent_at);
        $this->assertNotNull($missingPde->refresh()->confirmation_email_sent_at);
    }

    public function test_dry_run_does_not_send_or_mark_applications(): void
    {
        Mail::fake();

        $application = $this->recruitmentApplication();

        $this->artisan('applications:send-missing-confirmations', [
            '--type' => 'recruitment',
            '--dry-run' => true,
        ])->assertSuccessful();

        Mail::assertNothingSent();
        $this->assertNull($application->refresh()->confirmation_email_sent_at);
    }
}
