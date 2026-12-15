<?php

namespace App\Filament\Pages;

use App\Models\PdeApplication;
use App\Models\RecruitmentApplication;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class EmailConfirmations extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static ?string $navigationLabel = 'Status & Email';

    protected static ?string $title = 'Status & Email — Confirmation Emails';

    protected static ?string $slug = 'email-confirmations';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.pages.email-confirmations';

    /**
     * @return array<string, int|string>
     */
    public function getEmailStats(): array
    {
        $recruitmentTotal = RecruitmentApplication::count();
        $recruitmentSent = RecruitmentApplication::query()
            ->whereNotNull('confirmation_email_sent_at')
            ->count();
        $recruitmentPending = max(0, $recruitmentTotal - $recruitmentSent);

        $pdeTotal = PdeApplication::count();
        $pdeSent = PdeApplication::query()
            ->whereNotNull('confirmation_email_sent_at')
            ->count();
        $pdePending = max(0, $pdeTotal - $pdeSent);

        $sentPercent = $recruitmentTotal > 0
            ? round(($recruitmentSent / $recruitmentTotal) * 100, 1)
            : 100.0;

        return [
            'recruitment_total' => $recruitmentTotal,
            'recruitment_sent' => $recruitmentSent,
            'recruitment_pending' => $recruitmentPending,
            'recruitment_percent' => $sentPercent,
            'pde_total' => $pdeTotal,
            'pde_sent' => $pdeSent,
            'pde_pending' => $pdePending,
            'total_sent' => $recruitmentSent + $pdeSent,
            'total_pending' => $recruitmentPending + $pdePending,
        ];
    }

    public function refreshStats(): void
    {
        // Livewire re-renders the view, which re-reads getEmailStats().
    }
}
