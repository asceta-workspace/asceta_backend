<?php

namespace App\Filament\Resources\Inbox\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Message')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(150),
                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(150),
                        TextInput::make('phone')
                            ->tel()
                            ->maxLength(20),
                        TextInput::make('subject')
                            ->maxLength(200),
                        Textarea::make('message')
                            ->required()
                            ->rows(6)
                            ->columnSpanFull(),
                    ]),
                Section::make('Handling')
                    ->columns(2)
                    ->schema([
                        Select::make('status')
                            ->options([
                                'new' => 'New',
                                'read' => 'Read',
                                'replied' => 'Replied',
                                'archived' => 'Archived',
                            ])
                            ->default('new')
                            ->required(),
                        Textarea::make('admin_notes')
                            ->label('Admin Notes')
                            ->rows(4)
                            ->columnSpanFull(),
                        DateTimePicker::make('read_at')
                            ->label('Read At'),
                        DateTimePicker::make('replied_at')
                            ->label('Replied At'),
                    ]),
            ]);
    }
}
