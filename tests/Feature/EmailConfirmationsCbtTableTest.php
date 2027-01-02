<?php

namespace Tests\Feature;

use App\Filament\Pages\EmailConfirmations;
use App\Models\RecruitmentApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class EmailConfirmationsCbtTableTest extends TestCase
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
            'application_status' => 'shortlisted',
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

    public function test_status_and_email_page_lists_only_applicants_who_received_the_cbt_invitation(): void
    {
        $invited = $this->makeApplication([
            'application_id' => 'APP-0001',
            'full_name' => 'Invited Applicant',
            'email' => 'invited@example.com',
            'cbt_invitation_sent_at' => now(),
        ]);

        $shortlistedNotInvited = $this->makeApplication([
            'application_id' => 'APP-0002',
            'full_name' => 'Shortlisted No Email',
            'email' => 'noemail@example.com',
            'cbt_invitation_sent_at' => null,
        ]);

        $submitted = $this->makeApplication([
            'application_id' => 'APP-0003',
            'full_name' => 'Submitted Applicant',
            'email' => 'submitted@example.com',
            'application_status' => 'submitted',
            'cbt_invitation_sent_at' => null,
        ]);

        $this->actingAs($this->admin());

        $component = Livewire::test(EmailConfirmations::class)
            ->assertSuccessful()
            ->assertCanSeeTableRecords([$invited])
            ->assertCanNotSeeTableRecords([$shortlistedNotInvited, $submitted]);

        $stats = $component->instance()->getEmailStats();
        $this->assertSame(1, $stats['cbt_invited']);
        $this->assertSame(2, $stats['cbt_shortlisted']);
    }

    public function test_table_can_be_filtered_by_position(): void
    {
        $auditor = $this->makeApplication([
            'application_id' => 'APP-0001',
            'full_name' => 'Auditor Applicant',
            'email' => 'auditor@example.com',
            'position_applied' => 'Auditor II',
            'cbt_invitation_sent_at' => now(),
        ]);

        $stores = $this->makeApplication([
            'application_id' => 'APP-0002',
            'full_name' => 'Stores Applicant',
            'email' => 'stores@example.com',
            'position_applied' => 'Stores Officer',
            'cbt_invitation_sent_at' => now(),
        ]);

        $this->actingAs($this->admin());

        Livewire::test(EmailConfirmations::class)
            ->filterTable('position_applied', 'Stores Officer')
            ->assertCanSeeTableRecords([$stores])
            ->assertCanNotSeeTableRecords([$auditor]);
    }
}
