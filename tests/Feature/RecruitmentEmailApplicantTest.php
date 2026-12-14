<?php

namespace Tests\Feature;

use App\Filament\Resources\Recruitments\Pages\ListRecruitmentApplications;
use App\Mail\ApplicationStatusEmail;
use App\Models\RecruitmentApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RecruitmentEmailApplicantTest extends TestCase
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
            'staff_category' => 'academic',
            'position_applied' => 'Lecturer II',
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

    public function test_admin_can_email_the_applicant_about_the_application_status(): void
    {
        Mail::fake();

        $application = $this->makeApplication();
        $this->actingAs($this->admin());

        Livewire::test(ListRecruitmentApplications::class)
            ->callTableAction('emailApplicant', $application)
            ->assertSuccessful();

        Mail::assertSent(ApplicationStatusEmail::class, function (ApplicationStatusEmail $mail) use ($application): bool {
            return $mail->fullName === $application->full_name
                && $mail->applicationId === $application->application_id
                && $mail->statusLabel === RecruitmentApplication::statusOptions()[$application->application_status];
        });
    }

}
