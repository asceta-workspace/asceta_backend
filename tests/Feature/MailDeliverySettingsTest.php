<?php

namespace Tests\Feature;

use App\Filament\Pages\RecruitmentSettings;
use App\Models\Setting;
use App\Models\User;
use App\Support\MailDelivery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MailDeliverySettingsTest extends TestCase
{
    use RefreshDatabase;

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

        $user->assignRole(Role::findOrCreate('super_admin', 'web'));

        return $user;
    }

    public function test_both_mode_points_the_mailer_at_the_hostinger_resend_round_robin(): void
    {
        Setting::set(MailDelivery::RESEND_KEY, 're_test_key');
        Setting::set(MailDelivery::MODE_KEY, MailDelivery::MODE_BOTH);

        config(['mail.default' => 'smtp', 'services.resend.key' => null]);
        MailDelivery::apply();

        $this->assertSame('hostinger_resend_roundrobin', config('mail.default'));
        $this->assertSame('re_test_key', config('services.resend.key'));
        $this->assertSame(['smtp', 'resend'], config('mail.mailers.hostinger_resend_roundrobin.mailers'));
        $this->assertSame('roundrobin', config('mail.mailers.hostinger_resend_roundrobin.transport'));
    }

    public function test_hostinger_first_mode_uses_the_failover_mailer(): void
    {
        Setting::set(MailDelivery::RESEND_KEY, 're_test_key');
        Setting::set(MailDelivery::MODE_KEY, MailDelivery::MODE_HOSTINGER_FIRST);

        config(['mail.default' => 'smtp']);
        MailDelivery::apply();

        $this->assertSame('hostinger_resend_failover', config('mail.default'));
        $this->assertSame(['smtp', 'resend'], config('mail.mailers.hostinger_resend_failover.mailers'));
    }

    public function test_modes_that_need_resend_are_ignored_without_an_api_key(): void
    {
        Setting::set(MailDelivery::RESEND_KEY, '');
        Setting::set(MailDelivery::MODE_KEY, MailDelivery::MODE_BOTH);

        config(['mail.default' => 'smtp']);
        MailDelivery::apply();

        $this->assertSame('smtp', config('mail.default'));
    }

    public function test_settings_page_saves_the_delivery_mode_and_resend_key(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(RecruitmentSettings::class)
            ->set('mailDeliveryMode', MailDelivery::MODE_BOTH)
            ->set('resendApiKey', 're_live_example')
            ->call('save');

        $this->assertSame(MailDelivery::MODE_BOTH, Setting::get(MailDelivery::MODE_KEY));
        $this->assertSame('re_live_example', Setting::get(MailDelivery::RESEND_KEY));
    }

    public function test_settings_page_falls_back_to_hostinger_when_the_key_is_missing(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(RecruitmentSettings::class)
            ->set('mailDeliveryMode', MailDelivery::MODE_RESEND)
            ->set('resendApiKey', '')
            ->call('save')
            ->assertNotified('Resend API key is missing');

        $this->assertSame(MailDelivery::MODE_HOSTINGER, Setting::get(MailDelivery::MODE_KEY));
    }
}
