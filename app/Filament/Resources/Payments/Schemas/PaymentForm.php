<?php

namespace App\Filament\Resources\Payments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('txn_ref')
                    ->required(),
                TextInput::make('merchant_code'),
                TextInput::make('amount')
                    ->required()
                    ->numeric(),
                TextInput::make('currency')
                    ->required()
                    ->default('566'),
                TextInput::make('description'),
                TextInput::make('payment_reference'),
                DateTimePicker::make('transaction_date'),
                TextInput::make('response_code'),
                TextInput::make('response_description'),
                TextInput::make('status')
                    ->required()
                    ->default('pending'),
                TextInput::make('customer_email')
                    ->email(),
                TextInput::make('paymentable_id'),
                TextInput::make('paymentable_type'),
            ]);
    }
}
