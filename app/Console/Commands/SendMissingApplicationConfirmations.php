<?php

namespace App\Console\Commands;

use App\Mail\ApplicationReceivedEmail;
use App\Mail\RecruitmentApplicationReceivedEmail;
use App\Models\PdeApplication;
use App\Models\RecruitmentApplication;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;

/**
 * Sends/re-sends the submission confirmation to applicants.
 *
 * Existing applications pre-date confirmation_email_sent_at tracking, so any
 * record still having a null timestamp is treated as "not confirmed" unless
 * --include-all is used. After a successful send the timestamp is recorded,
 * making repeat runs safe (they will not duplicate unless --resend is used).
 */
class SendMissingApplicationConfirmations extends Command
{
    protected $signature = 'applications:send-missing-confirmations
                            {--type= : recruitment, pde, or all (default: all)}
                            {--dry-run : List missing confirmations without sending}
                            {--include-all : Include applications that already have a confirmation timestamp}
                            {--resend : Alias for --include-all}
                            {--delay-ms=200 : Delay between sends to avoid SMTP bursts}
{--limit=0 : Maximum number of emails to send in this run (0 = no limit)}
{--stop-on-ratelimit : Stop the run when the SMTP server reports a rate limit}';

    protected $description = 'Send application-received confirmation emails to applicants who have not been sent one';

    public function handle(): int
    {
        $type = strtolower((string) ($this->option('type') ?: 'all'));
        $dryRun = (bool) $this->option('dry-run');
        $includeAll = (bool) $this->option('include-all') || (bool) $this->option('resend');
        $delayMs = max(0, (int) $this->option('delay-ms'));
$limit = max(0, (int) $this->option('limit'));
$stopOnRateLimit = (bool) $this->option('stop-on-ratelimit');

        $summary = ['recruitment' => [0, 0], 'pde' => [0, 0]]; // [sent, failed]

        if (in_array($type, ['recruitment', 'all'], true)) {
            $summary['recruitment'] = $this->sendFor(
                RecruitmentApplication::query(),
                fn (RecruitmentApplication $app) => new RecruitmentApplicationReceivedEmail(
                    applicantName: $app->full_name,
                    applicationNumber: $app->application_id,
                    jobTitle: $app->position_applied,
                    department: $app->department_or_school ?? '-',
                    applicationDate: $app->created_at?->format('F j, Y') ?? now()->format('F j, Y'),
                ),
                $includeAll,
                $dryRun,
                $delayMs,
                $limit,
                $stopOnRateLimit,
                'Recruitment',
            );
        }

        if (in_array($type, ['pde', 'all'], true)) {
            $summary['pde'] = $this->sendFor(
                PdeApplication::query()->whereNotNull('application_id')->where('paid', true),
                fn (PdeApplication $app) => new ApplicationReceivedEmail(
                    fullName: $app->full_name,
                    applicationId: $app->application_id,
                ),
                $includeAll,
                $dryRun,
                $delayMs,
                $limit,
                $stopOnRateLimit,
                'PDE',
            );
        }

        $this->newLine();
        $this->info(sprintf(
            'Done%s — Recruitment sent: %d, failed: %d | PDE sent: %d, failed: %d',
            $dryRun ? ' (dry-run, nothing sent)' : '',
            $summary['recruitment'][0],
            $summary['recruitment'][1],
            $summary['pde'][0],
            $summary['pde'][1],
        ));

        return $summary['recruitment'][1] + $summary['pde'][1] > 0 ? self::FAILURE : self::SUCCESS;
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder<\App\Models\RecruitmentApplication|\App\Models\PdeApplication>  $query
     * @return array{0:int,1:int}
     */
    private function sendFor($query, callable $makeMail, bool $includeAll, bool $dryRun, int $delayMs, int $limit, bool $stopOnRateLimit, string $label): array
    {
        if (!$includeAll) {
            $query->whereNull('confirmation_email_sent_at');
        }

        $cursor = $query->whereNotNull('email')->where('email', '!=', '')->oldest()->cursor();

        $sent = 0;
        $failed = 0;

        foreach ($cursor as $app) {
            /** @var Model $app */
            if ($limit > 0 && ($sent + $failed) >= $limit) {
                $this->line("Reached limit of {$limit} for {$label}; stopping this run.");
                break;
            }

            if ($dryRun) {
                $this->line("DRY-RUN [{$label}] #{$app->application_id} {$app->full_name} <{$app->email}>");
                $sent++; // used as "would send" count in dry-run summary
                continue;
            }

            try {
                Mail::to($app->email)->send($makeMail($app));
                $app->forceFill(['confirmation_email_sent_at' => now()])->saveQuietly();
                $sent++;
                $this->line("<fg=green>Sent</> [{$label}] #{$app->application_id} <{$app->email}>");
            } catch (\Throwable $e) {
                $msg = $e->getMessage();
                if ($stopOnRateLimit && preg_match('/ratelimit|too many messages|451 |450 /i', $msg)) {
                    $this->warn("Rate limit hit for {$label}; stopping this run: {$msg}");
                    break;
                }
                $failed++;
                $this->error("Failed [{$label}] #{$app->application_id} <{$app->email}>: {$e->getMessage()}");
                report($e);
            }

            if ($delayMs > 0) {
                usleep($delayMs * 1000);
            }
        }

        return [$sent, $failed];
    }
}
