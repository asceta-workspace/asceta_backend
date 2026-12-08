<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class PdeSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $navigationLabel = 'PDE Settings';

    protected static ?string $title = 'PDE Settings';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.pages.pde-settings';

    public bool $pdeOpen = true;

    public string $closedMessage = '';

    public string $deadline = '';

    public function mount(): void
    {
        $this->pdeOpen = Setting::boolean('pde_open', true);
        $this->closedMessage = (string) Setting::get('pde_closed_message', '');
        $this->deadline = (string) Setting::get('pde_deadline', 'First week of November 2026');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Toggle::make('pdeOpen')
                    ->label('PDE applications are open')
                    ->helperText('When off, the public PDE application form is closed and new submissions are rejected.')
                    ->onColor('success')
                    ->offColor('danger'),
                TextInput::make('deadline')
                    ->label('Application deadline (shown to applicants)')
                    ->maxLength(150),
                Textarea::make('closedMessage')
                    ->label('Message shown when closed')
                    ->rows(3)
                    ->placeholder('e.g. PDE applications for this session have closed. Please check back later.')
                    ->helperText('Optional. Displayed to applicants while the PDE portal is closed.'),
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
        Setting::set('pde_open', $this->pdeOpen ? '1' : '0');
        Setting::set('pde_closed_message', $this->closedMessage);
        Setting::set('pde_deadline', $this->deadline);

        Notification::make()
            ->title($this->pdeOpen ? 'PDE applications are now OPEN' : 'PDE applications are now CLOSED')
            ->success()
            ->send();
    }
}
