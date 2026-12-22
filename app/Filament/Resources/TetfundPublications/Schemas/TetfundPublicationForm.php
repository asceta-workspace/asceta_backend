<?php

namespace App\Filament\Resources\TetfundPublications\Schemas;

use App\Models\TetfundPublication;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class TetfundPublicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Title')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                Textarea::make('bio')
                    ->label('Bio')
                    ->rows(6)
                    ->maxLength(5000)
                    ->helperText('Short write-up shown on the TETFund page.')
                    ->columnSpanFull(),

                FileUpload::make('pdf_path')
                    ->label('TETFund PDF')
                    ->disk('public')
                    ->directory('tetfund/pdf')
                    ->acceptedFileTypes(['application/pdf'])
                    ->maxSize(20480)
                    ->nullable()
                    ->columnSpanFull(),

                Select::make('status')
                    ->options(TetfundPublication::statusOptions())
                    ->default('published')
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
