<?php

namespace Tests\Feature;

use App\Models\RecruitmentApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RecruitmentPublicApplyTest extends TestCase
{
    use RefreshDatabase;

    protected function payload(array $overrides = []): array
    {
        return array_merge([
            'surname' => 'Nwosu',
            'firstName' => 'Amaka',
            'otherNames' => 'Chidinma',
            'gender' => 'Female',
            'maritalStatus' => 'Other',
            'dateOfBirth' => '1990-07-22',
            'phoneNumber' => '08034567890',
            'email' => 'amaka.nwosu@example.com',
            'stateOfOrigin' => 'Abia',
            'lga' => 'Ohafia',
            'residentialAddress' => '5 Market Road, Ohafia',
            'positionId' => 'lecturer-1',
            'positionTitle' => 'Lecturer I',
            'salaryScale' => 'CONPCASS 5',
            'cadre' => 'academic',
            'specialization' => 'Business Education',
            'highestQualification' => 'Ph.D.',
            'institutionAttended' => 'University of Nigeria, Nsukka',
            'graduationYear' => '2018',
            'educationQualification' => 'Ph.D. Business Education',
            'nyscStatus' => 'discharged',
            'nyscCertificateNo' => 'NYSC/AB/2019/12345',
            'yearsOfExperience' => '8 years',
            'professionalBodyDetails' => 'TRCN, NAE',
            'publicationsSummary' => 'Three journal articles',
        ], $overrides);
    }

    public function test_public_form_submission_is_stored_and_mapped(): void
    {
        Storage::fake('public');

        $response = $this->postJson('/api/recruitment/apply', $this->payload());

        $response->assertStatus(201)
            ->assertJsonPath('message', 'Application submitted successfully')
            ->assertJsonStructure(['referenceId', 'application']);

        $this->assertStringStartsWith('RECRUIT/ACAD/', $response->json('referenceId'));

        $application = RecruitmentApplication::firstOrFail();

        $this->assertSame('Amaka Chidinma Nwosu', $application->full_name);
        $this->assertSame('female', $application->sex);
        $this->assertSame('other', $application->marital_status);
        $this->assertSame('academic', $application->staff_category);
        $this->assertSame('Lecturer I', $application->position_applied);
        $this->assertSame('lecturer-1', $application->position_id);
        $this->assertSame('CONPCASS 5', $application->salary_scale);
        $this->assertSame('discharged', $application->nysc_status);
        $this->assertSame('NYSC/AB/2019/12345', $application->nysc_certificate_no);
        $this->assertSame('submitted', $application->application_status);
        $this->assertSame('University of Nigeria, Nsukka', $application->education_history[0]['institution']);
        $this->assertSame('8 years', $application->work_experience[0]['duration']);
    }

    public function test_non_teaching_cadre_maps_to_non_academic(): void
    {
        $response = $this->postJson('/api/recruitment/apply', $this->payload([
            'cadre' => 'non-teaching',
            'positionTitle' => 'Administrative Officer',
        ]));

        $response->assertStatus(201);
        $this->assertStringStartsWith('RECRUIT/NONACAD/', $response->json('referenceId'));
        $this->assertSame('non_academic', RecruitmentApplication::first()->staff_category);
    }

    public function test_uploads_are_stored_on_the_public_disk(): void
    {
        Storage::fake('public');

        $this->post('/api/recruitment/apply', $this->payload([
            'passportPhoto' => UploadedFile::fake()->image('photo.png'),
            'cvDocument' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
            'credentialsDocument' => UploadedFile::fake()->create('certs.pdf', 100, 'application/pdf'),
        ]))->assertStatus(201);

        $application = RecruitmentApplication::firstOrFail();

        $this->assertStringStartsWith('recruitment/passports/', $application->passport_photo_path);
        $this->assertStringStartsWith('recruitment/cvs/', $application->cv_path);
        $this->assertStringStartsWith('recruitment/credentials/', $application->credentials_path);

        Storage::disk('public')->assertExists($application->cv_path);
    }

    public function test_duplicate_email_is_rejected(): void
    {
        $this->postJson('/api/recruitment/apply', $this->payload())->assertStatus(201);

        $this->postJson('/api/recruitment/apply', $this->payload())
            ->assertStatus(409)
            ->assertJsonPath('error', 'Duplicate email');
    }

    public function test_missing_required_fields_are_reported(): void
    {
        $this->postJson('/api/recruitment/apply', ['surname' => 'Only'])
            ->assertStatus(400)
            ->assertJsonPath('error', 'Missing required fields')
            ->assertJsonStructure(['errors' => ['firstName', 'email', 'positionTitle']]);
    }
}
