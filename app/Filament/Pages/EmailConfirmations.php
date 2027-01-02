<?php

namespace App\Filament\Pages;

use App\Models\PdeApplication;
use App\Models\RecruitmentApplication;
use App\Support\CbtInvitation;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class EmailConfirmations extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static ?string $navigationLabel = 'Status & Email';

    protected static ?string $title = 'Status & Email — Confirmation Emails';

    protected static ?string $slug = 'email-confirmations';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.pages.email-confirmations';

    /**
     * @return array<string, int|string>
     */
    public function getEmailStats(): array
    {
        $recruitmentTotal = RecruitmentApplication::count();
        $recruitmentSent = RecruitmentApplication::query()
            ->whereNotNull('confirmation_email_sent_at')
            ->count();
        $recruitmentPending = max(0, $recruitmentTotal - $recruitmentSent);

        $pdeTotal = PdeApplication::count();
        $pdeSent = PdeApplication::query()
            ->whereNotNull('confirmation_email_sent_at')
            ->count();
        $pdePending = max(0, $pdeTotal - $pdeSent);

        $cbtShortlisted = RecruitmentApplication::query()
            ->where('application_status', 'shortlisted')
            ->count();
        $cbtInvited = RecruitmentApplication::query()
            ->whereNotNull('cbt_invitation_sent_at')
            ->count();

        $sentPercent = $recruitmentTotal > 0
            ? round(($recruitmentSent / $recruitmentTotal) * 100, 1)
            : 100.0;

        return [
            'recruitment_total' => $recruitmentTotal,
            'recruitment_sent' => $recruitmentSent,
            'recruitment_pending' => $recruitmentPending,
            'recruitment_percent' => $sentPercent,
            'pde_total' => $pdeTotal,
            'pde_sent' => $pdeSent,
            'pde_pending' => $pdePending,
            'cbt_shortlisted' => $cbtShortlisted,
            'cbt_invited' => $cbtInvited,
            'total_sent' => $recruitmentSent + $pdeSent,
            'total_pending' => $recruitmentPending + $pdePending,
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                RecruitmentApplication::query()
                    ->whereNotNull('cbt_invitation_sent_at')
            )
            ->columns([
                TextColumn::make('application_id')
                    ->label('Application ID')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('full_name')
                    ->label('Applicant')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('position_applied')
                    ->label('Position')
                    ->searchable(),
                TextColumn::make('cbt_invitation_sent_at')
                    ->label('Invitation sent')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('cbt_invitation_sent_at', 'desc')
            ->filters([
                SelectFilter::make('position_applied')
                    ->label('Position')
                    ->options(fn (): array => RecruitmentApplication::query()
                        ->whereNotNull('cbt_invitation_sent_at')
                        ->distinct()
                        ->orderBy('position_applied')
                        ->pluck('position_applied', 'position_applied')
                        ->all()),
            ])
            ->paginated([10, 25, 50, 100])
            ->recordActions([
                Action::make('resendCbtInvitation')
                    ->label('Resend invitation')
                    ->icon(Heroicon::OutlinedPaperAirplane)
                    ->requiresConfirmation()
                    ->modalHeading('Resend CBT invitation')
                    ->modalDescription(fn (RecruitmentApplication $record): string => "Send the CBT examination invitation to {$record->full_name} ({$record->email}) again?")
                    ->modalSubmitActionLabel('Send invitation')
                    ->action(function (RecruitmentApplication $record): void {
                        try {
                            CbtInvitation::send($record);
                            Notification::make()
                                ->title('CBT invitation sent')
                                ->body("Emailed {$record->email}.")
                                ->success()
                                ->send();
                        } catch (\Throwable $e) {
                            report($e);
                            Notification::make()
                                ->title('CBT invitation could not be sent')
                                ->body(Str::limit($e->getMessage(), 200))
                                ->danger()
                                ->send();
                        }
                    }),
            ]);
    }

    public function refreshStats(): void
    {
        // Livewire re-renders the view, which re-reads getEmailStats().
    }
}
