<?php

namespace App\Filament\Resources\AccadApplies\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AccadApplyInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id')
                    ->label('ID'),
                TextEntry::make('surname'),
                TextEntry::make('full_name'),
                TextEntry::make('sex')
                    ->badge(),
                TextEntry::make('marital_status')
                    ->badge(),
                TextEntry::make('date_of_birth')
                    ->date(),
                TextEntry::make('phone_number'),
                TextEntry::make('email')
                    ->label('Email address'),
                TextEntry::make('state_of_origin'),
                TextEntry::make('local_government_area'),
                TextEntry::make('permanent_home_address')
                    ->columnSpanFull(),
                TextEntry::make('next_of_kin_name'),
                TextEntry::make('next_of_kin_relationship'),
                TextEntry::make('next_of_kin_phone'),
                TextEntry::make('next_of_kin_address')
                    ->columnSpanFull(),
                \Filament\Infolists\Components\ImageEntry::make('passport_photo_url')
                    ->label('Passport Photo')
                    ->disk('public') // Assuming images are stored in public disk
                    ->placeholder('-'),
                TextEntry::make('application_status')
                    ->badge(),
                IconEntry::make('paid')
                    ->boolean(),
                TextEntry::make('paid_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
