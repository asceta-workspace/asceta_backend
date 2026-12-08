<?php

namespace Tests\Feature;

use App\Models\RecruitmentApplication;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecruitmentToggleTest extends TestCase
{
    use RefreshDatabase;

    protected function payload(): array
    {
        return [
            'surname' => 'Nwosu',
            'firstName' => 'Amaka',
            'gender' => 'Female',
            'dateOfBirth' => '1990-07-22',
            'phoneNumber' => '08034567890',
            'email' => 'amaka.nwosu@example.com',
            'stateOfOrigin' => 'Abia',
            'lga' => 'Ohafia',
            'residentialAddress' => '5 Market Road, Ohafia',
            'positionTitle' => 'Lecturer I',
            'cadre' => 'academic',
        ];
    }

    public function test_recruitment_is_open_by_default(): void
    {
        $this->getJson('/api/recruitment/status')
            ->assertOk()
            ->assertJsonPath('open', true);
    }

    public function test_status_reflects_the_toggle(): void
    {
        Setting::set('recruitment_open', '0');
        Setting::set('recruitment_closed_message', 'Applications have closed.');

        $this->getJson('/api/recruitment/status')
            ->assertOk()
            ->assertJsonPath('open', false)
            ->assertJsonPath('message', 'Applications have closed.');
    }

    public function test_submissions_are_rejected_while_closed(): void
    {
        Setting::set('recruitment_open', '0');

        $this->postJson('/api/recruitment/apply', $this->payload())
            ->assertStatus(403)
            ->assertJsonPath('error', 'Recruitment closed');

        $this->assertSame(0, RecruitmentApplication::count());
    }

    public function test_submissions_are_accepted_while_open(): void
    {
        Setting::set('recruitment_open', '1');

        $this->postJson('/api/recruitment/apply', $this->payload())->assertStatus(201);

        $this->assertSame(1, RecruitmentApplication::count());
    }

    public function test_reopening_restores_submissions(): void
    {
        Setting::set('recruitment_open', '0');
        $this->postJson('/api/recruitment/apply', $this->payload())->assertStatus(403);

        Setting::set('recruitment_open', '1');
        $this->postJson('/api/recruitment/apply', $this->payload())->assertStatus(201);
    }
}
