<?php

namespace App\Filament\Resources\Newsletters\Tables;

use App\Mail\CustomNewsletterEmail;
use App\Models\Newsletter;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Mail;

class NewslettersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('email')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                EditAction::make(),
                Action::make('sendEmail')
                    ->icon('heroicon-o-envelope')
                    ->form([
                        TextInput::make('subject')->required(),
                        Textarea::make('content')->required(),
                    ])
                    ->action(function (Newsletter $record, array $data) {
                        Mail::to($record->email)->send(new CustomNewsletterEmail($data['subject'], $data['content']));
                        Notification::make()->title('Email sent')->success()->send();
                    }),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    BulkAction::make('sendEmail')
                        ->icon('heroicon-o-envelope')
                        ->form([
                            TextInput::make('subject')->required(),
                            Textarea::make('content')->required(),
                        ])
                        ->action(function (Collection $records, array $data) {
                            foreach ($records as $record) {
                                Mail::to($record->email)->send(new CustomNewsletterEmail($data['subject'], $data['content']));
                            }
                            Notification::make()->title('Emails sent')->success()->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                ]),
            ])
            ->headerActions([
                Action::make('sendToAll')
                    ->label('Send to All')
                    ->icon('heroicon-o-paper-airplane')
                    ->form([
                        TextInput::make('subject')->required(),
                        Textarea::make('content')->required(),
                    ])
                    ->action(function (array $data) {
                        Newsletter::chunk(100, function ($subscribers) use ($data) {
                            foreach ($subscribers as $subscriber) {
                                Mail::to($subscriber->email)->send(new CustomNewsletterEmail($data['subject'], $data['content']));
                            }
                        });
                        Notification::make()->title('Emails sent to all')->success()->send();
                    }),
            ]);
    }
}
