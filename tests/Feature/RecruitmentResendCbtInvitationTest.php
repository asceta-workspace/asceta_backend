<?php

namespace Tests\Feature;

use App\Filament\Pages\EmailConfirmations;
use App\Filament\Resources\Recruitments\Pages\ListRecruitmentApplications;
use App\Filament\Resources\Recruitments\Pages\ViewRecruitmentApplication;
use App\Mail\ApplicationStatusEmail;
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

class RecruitmentResendCbtInvitationTest extends TestCase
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
            'position_applied' => 'Administrative Officer II',
            'application_status' => 'shortlisted',
            'cbt_invitation_sent_at' => now()->subDay(),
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

    public function test_table_resend_action_emails_the_cbt_invitation_again_with_the_position_schedule(): void
    {
        Mail::fake();
        $this->actingAs($this->admin());

        Setting::set(RecruitmentApplicationObserver::POSITION_SCHEDULE_KEY, json_encode([
            'Administrative Officer II' => ['batch' => 'Batch B', 'time' => '9:30 AM'],
        ]));

        $application = $this->makeApplication();

        Livewire::test(ListRecruitmentApplications::class)
            ->callTableAction('resendCbtInvitation', $application)
            ->assertHasNoTableActionErrors()
            ->assertNotified('CBT invitation sent');

        Mail::assertSent(RecruitmentCbtInvitationEmail::class, fn (RecruitmentCbtInvitationEmail $mail): bool => $mail->hasTo('jdoe@example.com')
            && $mail->batch === 'Batch B'
            && $mail->time === '9:30 AM');

        $this->assertTrue($application->fresh()->cbt_invitation_sent_at->isToday());
    }

    public function test_status_and_email_page_resend_action_emails_the_invitation_again(): void
    {
        Mail::fake();
        $this->actingAs($this->admin());

        $application = $this->makeApplication();

        Livewire::test(EmailConfirmations::class)
            ->callTableAction('resendCbtInvitation', $application)
            ->assertHasNoTableActionErrors()
            ->assertNotified('CBT invitation sent');

        Mail::assertSent(RecruitmentCbtInvitationEmail::class, fn (RecruitmentCbtInvitationEmail $mail): bool => $mail->hasTo('jdoe@example.com'));
    }

    public function test_view_page_resend_action_emails_the_invitation_again(): void
    {
        Mail::fake();
        $this->actingAs($this->admin());

        $application = $this->makeApplication();

        Livewire::test(ViewRecruitmentApplication::class, ['record' => $application->getKey()])
            ->callAction('resendCbtInvitation')
            ->assertHasNoActionErrors()
            ->assertNotified('CBT invitation sent');

        Mail::assertSent(RecruitmentCbtInvitationEmail::class, fn (RecruitmentCbtInvitationEmail $mail): bool => $mail->hasTo('jdoe@example.com'));
    }

    public function test_resend_failure_is_reported_to_the_admin_instead_of_throwing(): void
    {
        $this->actingAs($this->admin());

        $application = $this->makeApplication(['cbt_invitation_sent_at' => null]);

        Mail::shouldReceive('to')
            ->andThrow(new \RuntimeException('451 4.7.1 Ratelimit "hostinger_out_ratelimit" exceeded'));

        Livewire::test(ListRecruitmentApplications::class)
            ->callTableAction('resendCbtInvitation', $application)
            ->assertHasNoTableActionErrors()
            ->assertNotified('CBT invitation could not be sent');

        $this->assertNull($application->fresh()->cbt_invitation_sent_at);
    }

    public function test_status_email_action_shows_a_notification_and_does_not_throw_on_failure(): void
    {
        Mail::fake();
        $this->actingAs($this->admin());

        $application = $this->makeApplication(['application_status' => 'approved']);

        Livewire::test(ListRecruitmentApplications::class)
            ->callTableAction('emailApplicant', $application)
            ->assertHasNoTableActionErrors()
            ->assertNotified('Status email sent');

        Mail::assertSent(ApplicationStatusEmail::class, fn (ApplicationStatusEmail $mail): bool => $mail->hasTo('jdoe@example.com'));
    }
}
