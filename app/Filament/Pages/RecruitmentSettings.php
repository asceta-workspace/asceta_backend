<?php

namespace App\Filament\Pages;

use App\Mail\RecruitmentCbtInvitationEmail;
use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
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

    public string $cbtExamDate = '';

    public string $cbtExamBatch = '';

    public string $cbtExamTime = '';

    public string $cbtExamVenue = '';

    public function mount(): void
    {
        $this->recruitmentOpen = Setting::boolean('recruitment_open', true);
        $this->closedMessage = (string) Setting::get('recruitment_closed_message', '');
        $this->cbtExamDate = $this->setting('recruitment_cbt_date', RecruitmentCbtInvitationEmail::DEFAULT_EXAM_DATE);
        $this->cbtExamBatch = $this->setting('recruitment_cbt_batch', RecruitmentCbtInvitationEmail::DEFAULT_BATCH);
        $this->cbtExamTime = $this->setting('recruitment_cbt_time', RecruitmentCbtInvitationEmail::DEFAULT_TIME);
        $this->cbtExamVenue = $this->setting('recruitment_cbt_venue', RecruitmentCbtInvitationEmail::DEFAULT_VENUE);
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
                Section::make('CBT Examination Invitation')
                    ->description('Details shown in the email sent automatically when an applicant is moved to "Shortlisted".')
                    ->columns(2)
                    ->schema([
                        TextInput::make('cbtExamDate')
                            ->label('Examination date')
                            ->maxLength(100)
                            ->required(),
                        TextInput::make('cbtExamBatch')
                            ->label('Batch')
                            ->maxLength(50)
                            ->required(),
                        TextInput::make('cbtExamTime')
                            ->label('Time')
                            ->maxLength(50)
                            ->required(),
                        TextInput::make('cbtExamVenue')
                            ->label('Venue')
                            ->maxLength(255)
                            ->required()
                            ->columnSpanFull(),
                    ]),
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
        Setting::set('recruitment_cbt_date', $this->cbtExamDate);
        Setting::set('recruitment_cbt_batch', $this->cbtExamBatch);
        Setting::set('recruitment_cbt_time', $this->cbtExamTime);
        Setting::set('recruitment_cbt_venue', $this->cbtExamVenue);

        Notification::make()
            ->title($this->recruitmentOpen ? 'Recruitment is now OPEN' : 'Recruitment is now CLOSED')
            ->success()
            ->send();
    }

    protected function setting(string $key, string $default): string
    {
        $value = Setting::get($key);

        return filled($value) ? (string) $value : $default;
    }
}
