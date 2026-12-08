<?php

namespace Tests\Feature;

use App\Filament\Resources\Recruitments\Pages\ListRecruitmentApplications;
use App\Filament\Resources\Recruitments\Pages\ViewRecruitmentApplication;
use App\Models\RecruitmentApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RecruitmentAdminDownloadTest extends TestCase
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
            'next_of_kin_name' => 'Jane Doe',
            'next_of_kin_relationship' => 'Sister',
            'next_of_kin_phone' => '08022222222',
            'next_of_kin_address' => '2 Test Road',
            'staff_category' => 'academic',
            'position_applied' => 'Lecturer II',
            'education_history' => [['institution' => 'UNN', 'qualification' => 'BSc', 'year' => '2012']],
            'application_status' => 'pending',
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
        $role = \Spatie\Permission\Models\Role::findOrCreate('super_admin', 'web');

        foreach (['ViewAny', 'View', 'Create', 'Update', 'Delete'] as $ability) {
            $role->givePermissionTo(
                \Spatie\Permission\Models\Permission::findOrCreate($ability . ':RecruitmentApplication', 'web')
            );
        }

        $user->assignRole($role);

        return $user;
    }

    public function test_admin_can_view_the_recruitment_list(): void
    {
        $this->makeApplication();

        $this->actingAs($this->admin());

        Livewire::test(ListRecruitmentApplications::class)
            ->assertSuccessful()
            ->assertCanSeeTableRecords(RecruitmentApplication::all());
    }

    public function test_admin_can_download_a_single_application(): void
    {
        $application = $this->makeApplication();

        $this->actingAs($this->admin());

        Livewire::test(ListRecruitmentApplications::class)
            ->callTableAction('download', $application)
            ->assertFileDownloaded('recruitment-application-APP-0001.csv');
    }

    public function test_admin_can_download_selected_applications(): void
    {
        $applications = collect([
            $this->makeApplication(['application_id' => 'APP-0001', 'email' => 'a@example.com']),
            $this->makeApplication(['application_id' => 'APP-0002', 'email' => 'b@example.com']),
        ]);

        $this->actingAs($this->admin());
        $this->travelTo(now()->setTime(12, 0, 0));

        Livewire::test(ListRecruitmentApplications::class)
            ->callTableBulkAction('downloadCsv', $applications)
            ->assertFileDownloaded('recruitment-applications-' . now()->format('Y-m-d-His') . '.csv');
    }

    public function test_admin_can_download_all_applications(): void
    {
        $this->makeApplication(['application_id' => 'APP-0001', 'email' => 'a@example.com']);
        $this->makeApplication(['application_id' => 'APP-0002', 'email' => 'b@example.com']);

        $this->actingAs($this->admin());
        $this->travelTo(now()->setTime(12, 0, 0));

        Livewire::test(ListRecruitmentApplications::class)
            ->callAction('downloadAll')
            ->assertFileDownloaded('recruitment-applications-all-' . now()->format('Y-m-d-His') . '.csv');
    }

    public function test_admin_can_download_from_the_view_page(): void
    {
        $application = $this->makeApplication();

        $this->actingAs($this->admin());

        Livewire::test(ViewRecruitmentApplication::class, ['record' => $application->getRouteKey()])
            ->assertSuccessful()
            ->callAction('downloadRecord')
            ->assertFileDownloaded('recruitment-application-APP-0001.csv');
    }
}
