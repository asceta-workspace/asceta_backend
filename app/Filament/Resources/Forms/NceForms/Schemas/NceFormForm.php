<?php

namespace App\Filament\Resources\Forms\NceForms\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class NceFormForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Personal Information')
                    ->columns(2)
                    ->schema([
                        TextInput::make('surname')->required(),
                        TextInput::make('full_name')->required(),
                        Select::make('sex')
                            ->options(['male' => 'Male', 'female' => 'Female'])
                            ->required(),
                        Select::make('marital_status')
                            ->options(['single' => 'Single', 'married' => 'Married', 'divorced' => 'Divorced', 'widowed' => 'Widowed'])
                            ->required(),
                        DatePicker::make('date_of_birth')->required(),
                        TextInput::make('phone_number')->tel()->required(),
                        TextInput::make('email')->label('Email address')->email()->required(),
                        TextInput::make('state_of_origin')->required(),
                        TextInput::make('local_government_area')->required(),
                        Textarea::make('permanent_home_address')->required()->columnSpanFull(),
                    ]),
                Section::make('Course Choice')
                    ->columns(2)
                    ->schema([
                        TextInput::make('course_choice')->required(),
                        Select::make('exam_type')
                            ->options(['waec' => 'WAEC', 'neco' => 'NECO'])
                            ->required(),
                        TextInput::make('passport_photo_path')->label('Passport Photo Path'),
                        TextInput::make('result_file_path')->label('Result File Path'),
                    ]),
                Section::make('Next of Kin')
                    ->columns(2)
                    ->schema([
                        TextInput::make('next_of_kin_name')->required(),
                        TextInput::make('next_of_kin_relationship')->required(),
                        TextInput::make('next_of_kin_phone')->tel()->required(),
                        Textarea::make('next_of_kin_address')->required()->columnSpanFull(),
                    ]),
                Section::make('Application Status')
                    ->columns(2)
                    ->schema([
                        Select::make('application_status')
                            ->options(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'])
                            ->default('pending')
                            ->required(),
                        Toggle::make('paid')->required(),
                        DateTimePicker::make('paid_at'),
                    ]),
            ]);
    }
}
