<?php

namespace App\Filament\Resources\Admissions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AdmissionFormForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('surname')
                    ->required(),
                TextInput::make('full_name')
                    ->required(),
                TextInput::make('sex')
                    ->required(),
                TextInput::make('marital_status')
                    ->required(),
                DatePicker::make('date_of_birth')
                    ->required(),
                TextInput::make('phone_number')
                    ->tel()
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('state_of_origin')
                    ->required(),
                TextInput::make('local_government_area')
                    ->required(),
                Textarea::make('permanent_home_address')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('next_of_kin_name')
                    ->required(),
                TextInput::make('next_of_kin_relationship')
                    ->required(),
                TextInput::make('next_of_kin_phone')
                    ->tel()
                    ->required(),
                Textarea::make('next_of_kin_address')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('college')
                    ->required(),
                TextInput::make('department')
                    ->required(),
                TextInput::make('exam_type')
                    ->required(),
                TextInput::make('passport_photo_path'),
                TextInput::make('result_file_path'),
                TextInput::make('application_status')
                    ->required()
                    ->default('pending'),
                Toggle::make('paid')
                    ->required(),
                DateTimePicker::make('paid_at'),
            ]);
    }
}
