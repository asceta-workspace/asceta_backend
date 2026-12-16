<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6">
        {{ $this->form }}

        <div class="flex items-center gap-3">
            <x-filament::button type="submit" icon="heroicon-o-check">
                Save settings
            </x-filament::button>

            <x-filament::badge :color="$admissionOpen ? 'success' : 'danger'" size="lg">
                {{ $admissionOpen ? 'Admission OPEN' : 'Admission CLOSED' }}
            </x-filament::badge>
        </div>
    </form>

    <div class="mt-8">
        <h2 class="text-lg font-semibold mb-1">Homepage slides</h2>
        <p class="text-sm text-gray-500 mb-4">
            These images are shown in the homepage hero slideshow, in this order.
        </p>

        @php($slides = $this->slides)

        @if ($slides->isEmpty())
            <p class="text-sm text-gray-500">No slides uploaded yet. The homepage will use its default images.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($slides as $slide)
                    <div class="rounded-xl border border-gray-200 dark:border-white/10 overflow-hidden bg-white dark:bg-gray-900">
                        <img
                            src="{{ asset('storage/' . $slide->image_path) }}"
                            alt="Slide {{ $loop->iteration }}"
                            class="w-full h-40 object-cover"
                        />
                        <div class="flex items-center justify-between gap-2 p-3">
                            <span class="text-xs text-gray-500">Slide #{{ $loop->iteration }}</span>
                            <div class="flex items-center gap-1">
                                <x-filament::button
                                    size="xs"
                                    color="gray"
                                    icon="heroicon-o-arrow-up"
                                    wire:click="moveSlide({{ $slide->id }}, 'up')"
                                    :disabled="$loop->first"
                                />
                                <x-filament::button
                                    size="xs"
                                    color="gray"
                                    icon="heroicon-o-arrow-down"
                                    wire:click="moveSlide({{ $slide->id }}, 'down')"
                                    :disabled="$loop->last"
                                />
                                <x-filament::button
                                    size="xs"
                                    color="danger"
                                    icon="heroicon-o-trash"
                                    wire:click="deleteSlide({{ $slide->id }})"
                                    wire:confirm="Delete this slide?"
                                />
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-filament-panels::page>
