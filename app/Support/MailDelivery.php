<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Chooses which mail transport(s) go out: Hostinger SMTP, Resend, or both.
 * Values live in the settings table so the admin can switch without touching
 * the server .env.
 */
class MailDelivery
{
    public const MODE_KEY = 'mail_delivery_mode';

    public const RESEND_KEY = 'resend_api_key';

    public const MODE_HOSTINGER = 'hostinger';

    public const MODE_RESEND = 'resend';

    public const MODE_BOTH = 'both';

    public const MODE_HOSTINGER_FIRST = 'hostinger_first';

    /**
     * @return array<string, string>
     */
    public static function modes(): array
    {
        return [
            self::MODE_HOSTINGER => 'Hostinger only',
            self::MODE_RESEND => 'Resend only',
            self::MODE_BOTH => 'Both — round robin (Hostinger + Resend, each email takes the next)',
            self::MODE_HOSTINGER_FIRST => 'Hostinger first, Resend as fallback',
        ];
    }

    /**
     * Point the mailer at the configured transport(s). Runs on every request,
     * plus queue workers and artisan commands.
     */
    public static function apply(): void
    {
        try {
            $apiKey = trim((string) Setting::get(self::RESEND_KEY, ''));
            $mode = (string) Setting::get(self::MODE_KEY, '');
        } catch (\Throwable $e) {
            // Settings table not migrated yet (fresh install or mid-deploy).
            return;
        }

        if ($apiKey !== '') {
            config(['services.resend.key' => $apiKey]);
        }

        $resendReady = $apiKey !== '';

        match ($mode) {
            self::MODE_HOSTINGER => config(['mail.default' => 'smtp']),
            self::MODE_RESEND => $resendReady ? config(['mail.default' => 'resend']) : null,
            self::MODE_BOTH => $resendReady ? config(['mail.default' => 'hostinger_resend_roundrobin']) : null,
            self::MODE_HOSTINGER_FIRST => $resendReady ? config(['mail.default' => 'hostinger_resend_failover']) : null,
            default => null,
        };
    }
}
