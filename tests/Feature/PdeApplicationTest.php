<?php

namespace Tests\Feature;

use App\Filament\Resources\Pde\Pages\ListPdeApplications;
use App\Models\PdeApplication;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PdeApplicationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Settings are cached forever; the array store survives between requests in a test.
        Cache::flush();
    }

    protected function payload(array $overrides = []): array
    {
        return array_merge([
            'surname' => 'Okafor',
            'first_name' => 'Ada',
            'other_names' => 'Ngozi',
            'sex' => 'female',
            'date_of_birth' => '1992-03-14',
            'phone_number' => '08033334444',
            'email' => 'ada.okafor@example.com',
            'marital_status' => 'single',
            'state_of_origin' => 'Abia',
            'local_government_area' => 'Arochukwu',
            'contact_address' => '12 College Road, Arochukwu',
            'next_of_kin_name' => 'Emeka Okafor',
            'next_of_kin_relationship' => 'Brother',
            'next_of_kin_phone' => '08055556666',
            'highest_qualification' => 'bachelor',
            'course_of_study' => 'Microbiology',
            'institution_attended' => 'Michael Okpara University of Agriculture',
            'year_of_graduation' => '2016',
            'nysc_status' => 'completed',
            'applicant_category' => 'non_education_graduate',
            'study_mode' => 'blended',
        ], $overrides);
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

    public function test_an_application_is_stored_with_a_reference_and_documents(): void
    {
        Storage::fake('public');

        $response = $this->postJson('/api/pde/apply', $this->payload([
            'passport_photo' => UploadedFile::fake()->image('passport.jpg'),
            'degree_certificate' => UploadedFile::fake()->create('degree.pdf', 200, 'application/pdf'),
        ]));

        $response->assertCreated()
            ->assertJsonPath('application.application_status', 'submitted');

        $application = PdeApplication::firstOrFail();

        $this->assertSame('PDE/' . date('Y') . '/00001', $application->application_id);
        $this->assertSame('Okafor Ada Ngozi', $application->full_name);
        $this->assertNotNull($application->passport_photo_path);
        $this->assertNotNull($application->degree_certificate_path);

        Storage::disk('public')->assertExists($application->passport_photo_path);
        Storage::disk('public')->assertExists($application->degree_certificate_path);
    }

    public function test_references_increment(): void
    {
        $this->postJson('/api/pde/apply', $this->payload())->assertCreated();
        $this->postJson('/api/pde/apply', $this->payload(['email' => 'second@example.com']))->assertCreated();

        $this->assertSame(
            ['PDE/' . date('Y') . '/00001', 'PDE/' . date('Y') . '/00002'],
            PdeApplication::orderBy('application_id')->pluck('application_id')->all()
        );
    }

    public function test_a_duplicate_email_is_rejected(): void
    {
        $this->postJson('/api/pde/apply', $this->payload())->assertCreated();

        $this->postJson('/api/pde/apply', $this->payload())
            ->assertStatus(409)
            ->assertJsonPath('error', 'Duplicate email');
    }

    public function test_missing_fields_return_a_validation_error(): void
    {
        $this->postJson('/api/pde/apply', ['surname' => 'Okafor'])
            ->assertStatus(400)
            ->assertJsonPath('error', 'Missing required fields');
    }

    public function test_submissions_are_refused_when_the_portal_is_closed(): void
    {
        Setting::set('pde_open', '0');
        Setting::set('pde_closed_message', 'PDE applications have closed.');

        $this->postJson('/api/pde/apply', $this->payload())
            ->assertStatus(403)
            ->assertJsonPath('message', 'PDE applications have closed.');

        $this->assertSame(0, PdeApplication::count());
    }

    public function test_status_endpoint_reports_the_toggle(): void
    {
        $this->getJson('/api/pde/status')
            ->assertOk()
            ->assertJsonPath('open', true);

        Setting::set('pde_open', '0');

        $this->getJson('/api/pde/status')->assertJsonPath('open', false);
    }

    public function test_an_application_can_be_looked_up_by_reference(): void
    {
        $this->postJson('/api/pde/apply', $this->payload())->assertCreated();

        $reference = PdeApplication::firstOrFail()->application_id;

        $this->getJson('/api/pde/application/' . $reference)
            ->assertOk()
            ->assertJsonPath('application_id', $reference)
            ->assertJsonPath('application_status', 'submitted');
    }

    public function test_status_can_be_updated_through_the_api(): void
    {
        $this->postJson('/api/pde/apply', $this->payload())->assertCreated();

        $reference = PdeApplication::firstOrFail()->application_id;

        $this->patchJson('/api/pde/application/' . $reference . '/status', ['status' => 'shortlisted'])
            ->assertOk();

        $application = PdeApplication::firstOrFail();

        $this->assertSame('shortlisted', $application->application_status);
        $this->assertNotNull($application->reviewed_at);
    }

    public function test_the_api_rejects_an_unknown_status(): void
    {
        $this->postJson('/api/pde/apply', $this->payload())->assertCreated();

        $reference = PdeApplication::firstOrFail()->application_id;

        $this->patchJson('/api/pde/application/' . $reference . '/status', ['status' => 'nonsense'])
            ->assertStatus(400)
            ->assertJsonPath('error', 'Invalid status');
    }

    public function test_an_admin_can_change_status_inline_from_the_table(): void
    {
        $this->postJson('/api/pde/apply', $this->payload())->assertCreated();

        $application = PdeApplication::firstOrFail();
        $this->actingAs($this->admin());

        Livewire::test(ListPdeApplications::class)
            ->call('updateTableColumnState', 'application_status', $application->getKey(), 'approved');

        $application->refresh();

        $this->assertSame('approved', $application->application_status);
        $this->assertNotNull($application->reviewed_at);
    }
}
