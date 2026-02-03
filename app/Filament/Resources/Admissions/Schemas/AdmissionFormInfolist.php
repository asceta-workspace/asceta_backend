<?php

namespace App\Filament\Resources\Admissions\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AdmissionFormInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Personal Information')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('application_id')
                            ->label('Application ID')
                            ->copyable(),
                        TextEntry::make('surname'),
                        TextEntry::make('full_name'),
                        TextEntry::make('sex'),
                        TextEntry::make('marital_status'),
                        TextEntry::make('date_of_birth')
                            ->date(),
                        TextEntry::make('phone_number'),
                        TextEntry::make('email')
                            ->label('Email address'),
                        TextEntry::make('state_of_origin'),
                        TextEntry::make('local_government_area'),
                        TextEntry::make('permanent_home_address')
                            ->columnSpanFull(),
                    ]),
                \Filament\Schemas\Components\Section::make('Academic Information')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('college'),
                        TextEntry::make('department'),
                        TextEntry::make('exam_type'),
                        \Filament\Infolists\Components\ImageEntry::make('passport_photo_path')
                            ->label('Passport Photo')
                            ->disk('public'),
                        TextEntry::make('result_file_path')
                            ->label('Result File')
                            ->url(fn($state) => $state ? asset('storage/' . $state) : null)
                            ->openUrlInNewTab(),
                    ]),
                \Filament\Schemas\Components\Section::make('Next of Kin')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('next_of_kin_name'),
                        TextEntry::make('next_of_kin_relationship'),
                        TextEntry::make('next_of_kin_phone'),
                        TextEntry::make('next_of_kin_address')
                            ->columnSpanFull(),
                    ]),
                \Filament\Schemas\Components\Section::make('Application Status')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('application_status')
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'pending' => 'gray',
                                'approved' => 'success',
                                'rejected' => 'danger',
                                default => 'gray',
                            }),
                        IconEntry::make('paid')
                            ->boolean(),
                        TextEntry::make('paid_at')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('created_at')
                            ->dateTime()
                            ->placeholder('-'),
                    ]),
            ]);
    }
}
