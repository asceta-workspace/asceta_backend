<?php

namespace App\Filament\Pages;

use App\Mail\RecruitmentCbtInvitationEmail;
use App\Models\RecruitmentApplication;
use App\Models\Setting;
use App\Observers\RecruitmentApplicationObserver;
use App\Support\MailDelivery;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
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

    /**
     * Per-position batch/time overrides, e.g. Administrative Officer II → Batch B, 9:30 AM.
     *
     * @var array<int, array{position?: string, batch?: string, time?: string}>
     */
    public array $cbtPositionSchedule = [];

    public string $mailDeliveryMode = MailDelivery::MODE_HOSTINGER;

    public string $resendApiKey = '';

    public function mount(): void
    {
        $this->recruitmentOpen = Setting::boolean('recruitment_open', true);
        $this->closedMessage = (string) Setting::get('recruitment_closed_message', '');
        $this->cbtExamDate = $this->setting('recruitment_cbt_date', RecruitmentCbtInvitationEmail::DEFAULT_EXAM_DATE);
        $this->cbtExamBatch = $this->setting('recruitment_cbt_batch', RecruitmentCbtInvitationEmail::DEFAULT_BATCH);
        $this->cbtExamTime = $this->setting('recruitment_cbt_time', RecruitmentCbtInvitationEmail::DEFAULT_TIME);
        $this->cbtExamVenue = $this->setting('recruitment_cbt_venue', RecruitmentCbtInvitationEmail::DEFAULT_VENUE);

        $this->cbtPositionSchedule = collect(RecruitmentApplicationObserver::positionSchedule())
            ->map(fn (array $entry, string $position): array => [
                'position' => $position,
                'batch' => (string) ($entry['batch'] ?? ''),
                'time' => (string) ($entry['time'] ?? ''),
            ])
            ->values()
            ->all();

        $this->mailDeliveryMode = $this->setting(MailDelivery::MODE_KEY, MailDelivery::MODE_HOSTINGER);
        $this->resendApiKey = (string) Setting::get(MailDelivery::RESEND_KEY, '');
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
                Section::make('Batch & time by position')
                    ->description('Optional. A position listed here uses its own batch and time; every other position uses the batch and time above.')
                    ->schema([
                        Repeater::make('cbtPositionSchedule')
                            ->label('Position schedules')
                            ->schema([
                                Select::make('position')
                                    ->label('Position')
                                    ->options(fn (): array => RecruitmentApplication::query()
                                        ->select('position_applied')
                                        ->distinct()
                                        ->orderBy('position_applied')
                                        ->pluck('position_applied', 'position_applied')
                                        ->all())
                                    ->searchable()
                                    ->required(),
                                TextInput::make('batch')
                                    ->label('Batch')
                                    ->maxLength(50)
                                    ->required(),
                                TextInput::make('time')
                                    ->label('Time')
                                    ->maxLength(50)
                                    ->required(),
                            ])
                            ->columns(3)
                            ->addActionLabel('Add position schedule')
                            ->defaultItems(0)
                            ->reorderable(false),
                    ]),
                Section::make('Email delivery')
                    ->description('Which service sends recruitment email. Hostinger is the college SMTP account; Resend is the API service used alongside it to get around Hostinger\'s hourly sending cap.')
                    ->columns(2)
                    ->schema([
                        Select::make('mailDeliveryMode')
                            ->label('Send email through')
                            ->options(MailDelivery::modes())
                            ->required(),
                        TextInput::make('resendApiKey')
                            ->label('Resend API key')
                            ->password()
                            ->revealable()
                            ->maxLength(255)
                            ->helperText('From resend.com → API Keys (starts with re_). The domain asceta.edu.ng must be verified in that Resend account.'),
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

        $schedule = [];
        foreach ($this->cbtPositionSchedule as $entry) {
            $position = trim((string) ($entry['position'] ?? ''));
            if ($position === '') {
                continue;
            }
            $schedule[$position] = [
                'batch' => trim((string) ($entry['batch'] ?? '')),
                'time' => trim((string) ($entry['time'] ?? '')),
            ];
        }
        Setting::set(
            RecruitmentApplicationObserver::POSITION_SCHEDULE_KEY,
            $schedule === [] ? '' : json_encode($schedule),
        );

        $resendKey = trim($this->resendApiKey);
        $mode = $this->mailDeliveryMode;

        if ($mode !== MailDelivery::MODE_HOSTINGER && $resendKey === '') {
            // Resend can't be used without a key — stay on Hostinger and say so.
            $mode = MailDelivery::MODE_HOSTINGER;
            $this->mailDeliveryMode = $mode;

            Notification::make()
                ->title('Resend API key is missing')
                ->body('Staying on Hostinger only until a Resend API key is entered.')
                ->warning()
                ->send();
        }

        Setting::set(MailDelivery::MODE_KEY, $mode);
        Setting::set(MailDelivery::RESEND_KEY, $resendKey);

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
