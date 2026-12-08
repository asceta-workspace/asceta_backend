<?php

namespace Tests\Feature;

use App\Filament\Resources\Recruitments\Pages\ListRecruitmentApplications;
use App\Models\RecruitmentApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RecruitmentStatusTest extends TestCase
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

    public function test_new_applications_start_as_submitted(): void
    {
        $this->assertSame('submitted', $this->makeApplication()->application_status);
    }

    public function test_status_options_cover_the_whole_workflow(): void
    {
        $this->assertSame(
            ['submitted', 'pending', 'under_review', 'shortlisted', 'approved', 'rejected'],
            array_keys(RecruitmentApplication::statusOptions())
        );
    }

    public function test_admin_can_change_status_inline_from_the_table(): void
    {
        $application = $this->makeApplication();
        $this->actingAs($this->admin());

        Livewire::test(ListRecruitmentApplications::class)
            ->call('updateTableColumnState', 'application_status', $application->getKey(), 'shortlisted');

        $application->refresh();

        $this->assertSame('shortlisted', $application->application_status);
        $this->assertNotNull($application->reviewed_at);
    }

    public function test_admin_can_change_status_for_several_applications_at_once(): void
    {
        $applications = collect([
            $this->makeApplication(['application_id' => 'APP-1', 'email' => 'a@example.com']),
            $this->makeApplication(['application_id' => 'APP-2', 'email' => 'b@example.com']),
        ]);

        $this->actingAs($this->admin());

        Livewire::test(ListRecruitmentApplications::class)
            ->callTableBulkAction('setStatus', $applications, ['application_status' => 'approved']);

        $this->assertSame(2, RecruitmentApplication::where('application_status', 'approved')->count());
    }

    public function test_api_accepts_the_new_statuses(): void
    {
        $application = $this->makeApplication();

        $this->patchJson("/api/recruitment/application/{$application->id}/status", ['status' => 'under_review'])
            ->assertOk();

        $this->assertSame('under_review', $application->fresh()->application_status);
    }

    public function test_api_rejects_an_unknown_status(): void
    {
        $application = $this->makeApplication();

        $this->patchJson("/api/recruitment/application/{$application->id}/status", ['status' => 'nonsense'])
            ->assertStatus(400)
            ->assertJsonPath('error', 'Invalid status');
    }
}
