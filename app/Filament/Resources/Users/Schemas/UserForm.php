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
                    ->revealable()
                    ->password()
                    ->required(),
          
                TextInput::make('first_name')
                    ->required(),
                TextInput::make('last_name')
                    ->required(),
             
                TextInput::make('phone')
                    ->tel(),

                Select::make('roles')
                    ->relationship('roles', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable(),
                    
                DateTimePicker::make('email_verified_at'),

                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
