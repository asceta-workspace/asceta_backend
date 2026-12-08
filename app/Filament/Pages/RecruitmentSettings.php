<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class RecruitmentSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPower;

    protected static ?string $navigationLabel = 'Recruitment Settings';

    protected static ?string $title = 'Recruitment Settings';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.pages.recruitment-settings';

    public bool $recruitmentOpen = false;

    public string $closedMessage = '';

    public function mount(): void
    {
        $this->recruitmentOpen = Setting::boolean('recruitment_open', true);
        $this->closedMessage = (string) Setting::get('recruitment_closed_message', '');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Toggle::make('recruitmentOpen')
                    ->label('Recruitment is open')
                    ->helperText('When off, the public application form is closed and new submissions are rejected.')
                    ->onColor('success')
                    ->offColor('danger'),
                Textarea::make('closedMessage')
                    ->label('Message shown when closed')
                    ->rows(3)
                    ->placeholder('e.g. Applications for this cycle have closed. Please check back later.')
                    ->helperText('Optional. Displayed to applicants while recruitment is closed.'),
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
        Setting::set('recruitment_open', $this->recruitmentOpen ? '1' : '0');
        Setting::set('recruitment_closed_message', $this->closedMessage);

        Notification::make()
            ->title($this->recruitmentOpen ? 'Recruitment is now OPEN' : 'Recruitment is now CLOSED')
            ->success()
            ->send();
    }
}
