<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                RichEditor::make('description')
                    ->required()
                    ->columnSpanFull(),
                DateTimePicker::make('event_date')
                    ->required(),
                TextInput::make('location'),
                FileUpload::make('image_url')
                    ->label('Event Image')
                    ->disk('public')
                    ->directory('events')
                    ->image(),
                Hidden::make('created_by_id')
                    ->default(fn() => auth()->id()),
            ]);
    }
}
