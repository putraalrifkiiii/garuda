<?php

namespace App\Filament\Resources\Transactions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class TransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Umum')
                    ->columnSpanFull()
                    ->schema([
                      Select::make('flight_id')
                          ->required()
                          ->relationship('flight', 'flight_number'),
                      Select::make('flight_class_id')
                              ->label('Flight Class')
                              ->options([
                                'economy' => 'Economy',
                                'business' => 'Business',
                            ])
                            ->required(),
                 ]),
               
                Section::make('Informasi Penumpang')
                    ->columnSpanFull()
                    ->schema([
                       TextInput::make('name')
                           ->required(),
                       TextInput::make('email')
                           ->label('Email address')
                           ->email()
                           ->required(),   
                       TextInput::make('phone')
                           ->tel()
                           ->required(),
                    ]),
                    
                TextInput::make('number_of_passengers')
                    ->required()
                    ->numeric(),
                TextInput::make('promo_code_id')
                    ->numeric(),
                Select::make('payment_status')
                    ->options(['pending' => 'Pending', 'paid' => 'Paid', 'failed' => 'Failed'])
                    ->default('pending')
                    ->required(),
                TextInput::make('subtotal')
                    ->numeric(),
                TextInput::make('grandtotal')
                    ->numeric(),
            ]);
    }
}