<?php

namespace Tests\Feature;

use App\Filament\Pages\RecruitmentSettings;
use App\Filament\Resources\Recruitments\Pages\ListRecruitmentApplications;
use App\Mail\RecruitmentCbtInvitationEmail;
use App\Models\RecruitmentApplication;
use App\Models\Setting;
use App\Models\User;
use App\Observers\RecruitmentApplicationObserver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RecruitmentShortlistAutoEmailTest extends TestCase
{
    use RefreshDatabase;

    protected function makeApplication(array $overrides = []): RecruitmentApplication
    {
        return RecruitmentApplication::create(array_merge([
            'application_id' => 'APP-0001',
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
            'staff_category' => 'non_academic',
            'position_applied' => 'Auditor II',
            'application_status' => 'submitted',
        ], $overrides));
    }

    protected function admin(): User
    {
        $user = User::create([
            'email' => 'admin-' . uniqid() . '@example.com',
            'password' => bcrypt('password'),
            'first_name' => 'Test',
            'last_name' => 'Admin',
            'phone' => '08000000000',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $role = Role::findOrCreate('super_admin', 'web');

        foreach (['ViewAny', 'View', 'Create', 'Update', 'Delete'] as $ability) {
            $role->givePermissionTo(Permission::findOrCreate($ability . ':RecruitmentApplication', 'web'));
        }

        $user->assignRole($role);

        return $user;
    }

    public function test_shortlisting_an_applicant_automatically_sends_the_cbt_invitation(): void
    {
        Mail::fake();

        $application = $this->makeApplication();
        $application->update(['application_status' => 'shortlisted']);

        Mail::assertSent(RecruitmentCbtInvitationEmail::class, function (RecruitmentCbtInvitationEmail $mail) use ($application): bool {
            $html = $mail->render();

            return $mail->hasTo($application->email)
                && $mail->fullName === $application->full_name
                && $mail->applicationId === $application->application_id
                && $mail->positionApplied === $application->position_applied
                && $mail->examDate === 'Thursday 7 January 2027'
                && $mail->batch === 'Batch A'
                && $mail->time === '9:00 AM'
                && str_contains($mail->venue, 'College e-Library Complex')
                && str_contains($html, 'Dear John Doe,')
                && str_contains($html, 'APP-0001')
                && str_contains($html, 'Auditor II')
                && str_contains($html, 'Thursday 7 January 2027')
                && str_contains($html, 'Batch A')
                && str_contains($html, '9:00 AM')
                && str_contains($html, 'Dr. Ndidi Anyatonwu')
                && str_contains($html, 'asceta.edu.ng');
        });

        Mail::assertSentCount(1);
        $this->assertNotNull($application->fresh()->cbt_invitation_sent_at);
    }

    public function test_changing_other_fields_or_other_statuses_does_not_send_the_invitation(): void
    {
        Mail::fake();

        $application = $this->makeApplication();

        $application->update(['admin_remarks' => 'Looks fine']);
        $application->update(['application_status' => 'under_review']);
        $application->update(['application_status' => 'rejected']);

        Mail::assertNotSent(RecruitmentCbtInvitationEmail::class);
    }

    public function test_an_already_invited_applicant_is_not_emailed_again(): void
    {
        Mail::fake();

        $application = $this->makeApplication([
            'application_status' => 'shortlisted',
            'cbt_invitation_sent_at' => now()->subDay(),
        ]);

        $application->update(['application_status' => 'approved']);
        $application->update(['application_status' => 'shortlisted']);

        Mail::assertNotSent(RecruitmentCbtInvitationEmail::class);
    }

    public function test_bulk_status_change_to_shortlisted_emails_every_selected_applicant(): void
    {
        Mail::fake();

        $applications = collect([
            $this->makeApplication(['application_id' => 'APP-0001', 'email' => 'a@example.com']),
            $this->makeApplication(['application_id' => 'APP-0002', 'email' => 'b@example.com']),
        ]);

        $this->actingAs($this->admin());

        Livewire::test(ListRecruitmentApplications::class)
            ->callTableBulkAction('setStatus', $applications, ['application_status' => 'shortlisted'])
            ->assertHasNoTableBulkActionErrors();

        Mail::assertSent(RecruitmentCbtInvitationEmail::class, 2);
        Mail::assertSent(RecruitmentCbtInvitationEmail::class, fn (RecruitmentCbtInvitationEmail $mail) => $mail->hasTo('a@example.com'));
        Mail::assertSent(RecruitmentCbtInvitationEmail::class, fn (RecruitmentCbtInvitationEmail $mail) => $mail->hasTo('b@example.com'));
        $this->assertNotNull($applications[0]->fresh()->cbt_invitation_sent_at);
        $this->assertNotNull($applications[1]->fresh()->cbt_invitation_sent_at);
    }

    public function test_recruitment_settings_page_shows_and_saves_the_cbt_details(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(RecruitmentSettings::class)
            ->assertSet('cbtExamDate', 'Thursday 7 January 2027')
            ->assertSet('cbtExamBatch', 'Batch A')
            ->assertSet('cbtExamTime', '9:00 AM')
            ->set('cbtExamDate', 'Friday 8 January 2027')
            ->set('cbtExamBatch', 'Batch B')
            ->set('cbtExamTime', '2:00 PM')
            ->set('cbtExamVenue', 'Main Auditorium')
            ->call('save');

        $this->assertSame('Friday 8 January 2027', Setting::get('recruitment_cbt_date'));
        $this->assertSame('Batch B', Setting::get('recruitment_cbt_batch'));
        $this->assertSame('2:00 PM', Setting::get('recruitment_cbt_time'));
        $this->assertSame('Main Auditorium', Setting::get('recruitment_cbt_venue'));
    }

    public function test_a_position_schedule_override_sets_its_own_batch_and_time(): void
    {
        Mail::fake();

        Setting::set(RecruitmentApplicationObserver::POSITION_SCHEDULE_KEY, json_encode([
            'Administrative Officer II' => ['batch' => 'Batch B', 'time' => '9:30 AM'],
        ]));

        $overridden = $this->makeApplication([
            'application_id' => 'APP-AO-1',
            'email' => 'ao@example.com',
            'position_applied' => 'Administrative Officer II',
        ]);
        $other = $this->makeApplication([
            'application_id' => 'APP-AUD-1',
            'email' => 'auditor@example.com',
            'position_applied' => 'Auditor II',
        ]);

        $overridden->update(['application_status' => 'shortlisted']);
        $other->update(['application_status' => 'shortlisted']);

        Mail::assertSent(RecruitmentCbtInvitationEmail::class, fn (RecruitmentCbtInvitationEmail $mail): bool => $mail->hasTo('ao@example.com')
            && $mail->batch === 'Batch B'
            && $mail->time === '9:30 AM'
            && $mail->examDate === 'Thursday 7 January 2027');

        Mail::assertSent(RecruitmentCbtInvitationEmail::class, fn (RecruitmentCbtInvitationEmail $mail): bool => $mail->hasTo('auditor@example.com')
            && $mail->batch === 'Batch A'
            && $mail->time === '9:00 AM');
    }

    public function test_recruitment_settings_page_saves_the_position_schedule(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(RecruitmentSettings::class)
            ->set('cbtPositionSchedule', [
                ['position' => 'Administrative Officer II', 'batch' => 'Batch B', 'time' => '9:30 AM'],
            ])
            ->call('save');

        $this->assertSame(
            ['Administrative Officer II' => ['batch' => 'Batch B', 'time' => '9:30 AM']],
            RecruitmentApplicationObserver::positionSchedule(),
        );
        $this->assertSame(
            ['batch' => 'Batch B', 'time' => '9:30 AM'],
            RecruitmentApplicationObserver::scheduleFor('Administrative Officer II'),
        );
        $this->assertSame(
            ['batch' => 'Batch A', 'time' => '9:00 AM'],
            RecruitmentApplicationObserver::scheduleFor('Auditor II'),
        );
    }

    public function test_the_invitation_details_come_from_the_recruitment_settings(): void
    {
        Mail::fake();

        Setting::set('recruitment_cbt_date', 'Friday 8 January 2027');
        Setting::set('recruitment_cbt_batch', 'Batch B');
        Setting::set('recruitment_cbt_time', '2:00 PM');
        Setting::set('recruitment_cbt_venue', 'Main Auditorium');

        $this->makeApplication()->update(['application_status' => 'shortlisted']);

        Mail::assertSent(RecruitmentCbtInvitationEmail::class, function (RecruitmentCbtInvitationEmail $mail): bool {
            return $mail->examDate === 'Friday 8 January 2027'
                && $mail->batch === 'Batch B'
                && $mail->time === '2:00 PM'
                && $mail->venue === 'Main Auditorium';
        });
    }
}
