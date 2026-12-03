<?php

namespace App\Filament\Resources\Inbox\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactMessageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Message')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name'),
                        TextEntry::make('email'),
                        TextEntry::make('phone')->placeholder('-'),
                        TextEntry::make('subject')->placeholder('-'),
                        TextEntry::make('message')->columnSpanFull(),
                    ]),
                Section::make('Handling')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'new' => 'info',
                                'read' => 'gray',
                                'replied' => 'success',
                                'archived' => 'warning',
                                default => 'gray',
                            }),
                        TextEntry::make('read_at')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('replied_at')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('admin_notes')
                            ->columnSpanFull()
                            ->placeholder('-'),
                        TextEntry::make('created_at')
                            ->label('Received At')
                            ->dateTime(),
                    ]),
            ]);
    }
}
