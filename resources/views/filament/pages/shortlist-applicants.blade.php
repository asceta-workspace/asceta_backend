<x-filament-panels::page>
    <div class="space-y-6">
        <div class="rounded-xl bg-white p-5 shadow ring-1 ring-gray-950/5 dark:bg-white/5 dark:ring-white/10">
            <h2 class="text-base font-semibold text-gray-900 dark:text-white">Shortlisted applicants</h2>
            <p class="mt-1 text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                Applicants marked <strong>Shortlisted</strong> in Recruitment Applications appear here.
                Select applicants and use <strong>Email selected applicants</strong> to send the shortlist notification,
                optionally adding next-stage instructions.
            </p>
        </div>

        {{ $this->table }}
    </div>
</x-filament-panels::page>
