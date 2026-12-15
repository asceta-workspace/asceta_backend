<?php

namespace App\Filament\Resources\NewsletterPublications\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class NewsletterPublicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Newsletter title')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                Textarea::make('description')
                    ->label('Bio / description of the newsletter')
                    ->rows(5)
                    ->maxLength(5000)
                    ->helperText('A short summary shown alongside the newsletter.')
                    ->columnSpanFull(),

                FileUpload::make('pdf_path')
                    ->label('Newsletter PDF')
                    ->disk('public')
                    ->directory('newsletters/pdf')
                    ->acceptedFileTypes(['application/pdf'])
                    ->maxSize(20480)
                    ->nullable(),

                FileUpload::make('image_path')
                    ->label('Cover image')
                    ->disk('public')
                    ->directory('newsletters/images')
                    ->image()
                    ->maxSize(10240)
                    ->nullable(),

                Select::make('status')
                    ->options(\App\Models\NewsletterPublication::statusOptions())
                    ->default('draft')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Set $set, Get $get, ?string $state): void {
                        if ($state === 'published' && ! $get('published_at')) {
                            $set('published_at', now());
                        }
                    }),

                DateTimePicker::make('published_at')
                    ->label('Published at')
                    ->visible(fn (Get $get): bool => $get('status') === 'published')
                    ->nullable(),
            ]);
    }
}
