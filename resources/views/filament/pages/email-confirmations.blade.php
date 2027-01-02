<x-filament-panels::page>
    @php($stats = $this->getEmailStats())

    <div class="space-y-6" wire:poll.15s="refreshStats">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl bg-white p-5 shadow ring-1 ring-gray-950/5 dark:bg-white/5 dark:ring-white/10">
                <p class="text-sm text-gray-500 dark:text-gray-400">Recruitment emails sent</p>
                <p class="mt-1 text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($stats['recruitment_sent']) }}</p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    {{ number_format($stats['recruitment_percent'], 1) }}% of {{ number_format($stats['recruitment_total']) }} applicants
                </p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow ring-1 ring-gray-950/5 dark:bg-white/5 dark:ring-white/10">
                <p class="text-sm text-gray-500 dark:text-gray-400">Recruitment pending</p>
                <p class="mt-1 text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($stats['recruitment_pending']) }}</p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Not yet emailed</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow ring-1 ring-gray-950/5 dark:bg-white/5 dark:ring-white/10">
                <p class="text-sm text-gray-500 dark:text-gray-400">PDE emails sent</p>
                <p class="mt-1 text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($stats['pde_sent']) }}</p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    of {{ number_format($stats['pde_total']) }} PDE applicants
                </p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow ring-1 ring-gray-950/5 dark:bg-white/5 dark:ring-white/10">
                <p class="text-sm text-gray-500 dark:text-gray-400">PDE pending</p>
                <p class="mt-1 text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($stats['pde_pending']) }}</p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Not yet emailed</p>
            </div>
        </div>

        <div class="rounded-xl bg-white p-5 shadow ring-1 ring-gray-950/5 dark:bg-white/5 dark:ring-white/10">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-gray-900 dark:text-white">Recruitment progress</h2>
                <span class="text-sm text-gray-500 dark:text-gray-400">
                    {{ number_format($stats['recruitment_sent']) }} / {{ number_format($stats['recruitment_total']) }} sent
                </span>
            </div>
            <div class="mt-3 h-3 overflow-hidden rounded-full bg-gray-200 dark:bg-white/10">
                <div
                    class="h-full rounded-full bg-emerald-500 transition-all duration-500"
                    style="width: {{ $stats['recruitment_percent'] }}%"
                ></div>
            </div>
            <p class="mt-3 text-xs leading-relaxed text-gray-500 dark:text-gray-400">
                Counts refresh automatically every 15 seconds. “Pending” means no confirmation email has been
                recorded for that applicant yet. Total sent across Recruitment and PDE:
                <strong>{{ number_format($stats['total_sent']) }}</strong>
                ({{ number_format($stats['total_pending']) }} still pending).
            </p>
        </div>

        <div class="rounded-xl bg-white p-5 shadow ring-1 ring-gray-950/5 dark:bg-white/5 dark:ring-white/10">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-gray-900 dark:text-white">CBT invitation emails sent</h2>
                <span class="text-sm text-gray-500 dark:text-gray-400">
                    {{ number_format($stats['cbt_invited']) }} emailed &middot; {{ number_format($stats['cbt_shortlisted']) }} shortlisted
                </span>
            </div>
            <p class="mt-1 text-xs leading-relaxed text-gray-500 dark:text-gray-400">
                Every applicant below was shortlisted and sent the CBT examination invitation email automatically.
                Search by name, email or application number, or filter by position.
            </p>

            <div class="mt-4">
                {{ $this->table }}
            </div>
        </div>
    </div>
</x-filament-panels::page>
