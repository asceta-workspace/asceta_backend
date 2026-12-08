<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6">
        {{ $this->form }}

        <div class="flex items-center gap-3">
            <x-filament::button type="submit" icon="heroicon-o-check">
                Save settings
            </x-filament::button>

            <x-filament::badge :color="$recruitmentOpen ? 'success' : 'danger'" size="lg">
                {{ $recruitmentOpen ? 'Recruitment OPEN' : 'Recruitment CLOSED' }}
            </x-filament::badge>
        </div>
    </form>
</x-filament-panels::page>
