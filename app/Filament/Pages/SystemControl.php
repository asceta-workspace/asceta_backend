<?php

namespace App\Filament\Pages;

use App\Models\HomeSlide;
use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;

class SystemControl extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'System Control';

    protected static ?string $title = 'System Control';

    protected static ?int $navigationSort = 0;

    protected string $view = 'filament.pages.system-control';

    public bool $admissionOpen = true;

    public string $admissionClosedMessage = '';

    /** @var array<int, string> */
    public array $slideUploads = [];

    public function mount(): void
    {
        $this->admissionOpen = Setting::boolean('admission_open', true);
        $this->admissionClosedMessage = (string) Setting::get('admission_closed_message', '');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Toggle::make('admissionOpen')
                    ->label('Admission process is open')
                    ->helperText('When off, the public admission application form is closed and new submissions are rejected.')
                    ->onColor('success')
                    ->offColor('danger'),
                Textarea::make('admissionClosedMessage')
                    ->label('Message shown when admission is closed')
                    ->rows(3)
                    ->placeholder('e.g. Admission applications are currently closed. Please check back later.')
                    ->helperText('Optional. Displayed to applicants while admission is closed.'),
                FileUpload::make('slideUploads')
                    ->label('Upload homepage slides')
                    ->helperText('Images shown in the homepage hero slideshow. Uploaded slides are added to the end of the list.')
                    ->multiple()
                    ->image()
                    ->disk('public')
                    ->directory('slides')
                    ->maxSize(10240)
                    ->reorderable()
                    ->columnSpanFull(),
            ])
            ->statePath('');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('save')
                ->label('Save')
                ->action('save'),
        ];
    }

    public function save(): void
    {
        Setting::set('admission_open', $this->admissionOpen ? '1' : '0');
        Setting::set('admission_closed_message', $this->admissionClosedMessage);

        $added = 0;
        $nextOrder = (int) HomeSlide::query()->max('sort_order') + 1;

        foreach ((array) $this->slideUploads as $path) {
            if (! is_string($path) || $path === '') {
                continue;
            }

            HomeSlide::create([
                'image_path' => $path,
                'sort_order' => $nextOrder++,
                'is_active' => true,
            ]);
            $added++;
        }

        $this->slideUploads = [];

        Notification::make()
            ->title($this->admissionOpen ? 'Admission is now OPEN' : 'Admission is now CLOSED')
            ->body($added > 0 ? "{$added} slide(s) uploaded." : null)
            ->success()
            ->send();
    }

    public function deleteSlide(int $id): void
    {
        $slide = HomeSlide::find($id);

        if (! $slide) {
            return;
        }

        if (filled($slide->image_path) && Storage::disk('public')->exists($slide->image_path)) {
            Storage::disk('public')->delete($slide->image_path);
        }

        $slide->delete();

        Notification::make()->title('Slide deleted')->success()->send();
    }

    public function moveSlide(int $id, string $direction): void
    {
        $slides = HomeSlide::query()->orderBy('sort_order')->orderBy('id')->get()->values();
        $index = $slides->search(fn (HomeSlide $slide) => $slide->id === $id);

        if ($index === false) {
            return;
        }

        $swapIndex = $direction === 'up' ? $index - 1 : $index + 1;

        if ($swapIndex < 0 || $swapIndex >= $slides->count()) {
            return;
        }

        $current = $slides[$index];
        $other = $slides[$swapIndex];

        $currentOrder = $current->sort_order;
        $current->update(['sort_order' => $other->sort_order]);
        $other->update(['sort_order' => $currentOrder]);
    }

    /**
     * @return \Illuminate\Support\Collection<int, HomeSlide>
     */
    public function getSlidesProperty()
    {
        return HomeSlide::query()->orderBy('sort_order')->orderBy('id')->get();
    }
}
