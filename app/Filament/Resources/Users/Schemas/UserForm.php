<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('password')
                    ->password()
                    ->required(),
                Select::make('role')
                    ->options(['student' => 'Student', 'lecturer' => 'Lecturer', 'admin' => 'Admin'])
                    ->default('student')
                    ->required(),
                TextInput::make('first_name')
                    ->required(),
                TextInput::make('last_name')
                    ->required(),
                TextInput::make('student_id'),
                TextInput::make('staff_id'),
                TextInput::make('phone')
                    ->tel(),
                TextInput::make('department'),
                TextInput::make('jamb_reg_no'),
                TextInput::make('waec_reg_no'),
                DatePicker::make('waec_exam_date'),
                Toggle::make('is_active')
                    ->required(),
                DateTimePicker::make('email_verified_at'),
            ]);
    }
}
