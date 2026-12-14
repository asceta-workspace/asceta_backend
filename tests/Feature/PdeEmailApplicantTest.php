<?php

namespace Tests\Feature;

use App\Filament\Resources\Pde\Pages\ListPdeApplications;
use App\Mail\ApplicationStatusEmail;
use App\Models\PdeApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PdeEmailApplicantTest extends TestCase
{
    use RefreshDatabase;

    protected function makeApplication(array $overrides = []): PdeApplication
    {
        return PdeApplication::create(array_merge([
            'application_id' => 'PDE/2026/00001',
            'surname' => 'Okafor',
            'first_name' => 'Ada',
            'other_names' => 'Ngozi',
            'email' => 'ada.okafor@example.com',
            'sex' => 'female',
            'date_of_birth' => '1992-03-14',
            'phone_number' => '08033334444',
            'marital_status' => 'single',
            'state_of_origin' => 'Abia',
            'local_government_area' => 'Arochukwu',
            'contact_address' => '12 College Road',
            'highest_qualification' => 'bachelor',
            'course_of_study' => 'Microbiology',
            'institution_attended' => 'Michael Okpara University',
            'year_of_graduation' => '2016',
            'applicant_category' => 'non_education_graduate',
            'study_mode' => 'blended',
            'application_status' => 'submitted',
        ], $overrides));
    }

    protected function admin(): User
    {
        $user = User::create([
            'email' => 'pde-admin-' . uniqid() . '@example.com',
            'password' => bcrypt('password'),
            'first_name' => 'Test',
            'last_name' => 'Admin',
            'phone' => '08000000000',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $role = Role::findOrCreate('super_admin', 'web');

        foreach (['ViewAny', 'View', 'Create', 'Update', 'Delete'] as $ability) {
            $role->givePermissionTo(Permission::findOrCreate($ability . ':PdeApplication', 'web'));
        }

        $user->assignRole($role);

        return $user;
    }

    public function test_admin_can_email_the_applicant_about_the_application_status(): void
    {
        Mail::fake();

        $application = $this->makeApplication();
        $this->actingAs($this->admin());

        Livewire::test(ListPdeApplications::class)
            ->callTableAction('emailApplicant', $application)
            ->assertSuccessful();

        Mail::assertSent(ApplicationStatusEmail::class, function (ApplicationStatusEmail $mail) use ($application): bool {
            return $mail->fullName === $application->full_name
                && $mail->applicationId === $application->application_id
                && $mail->statusLabel === PdeApplication::statusOptions()[$application->application_status];
        });
    }
}
