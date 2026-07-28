<?php

namespace App\Filament\Resources\Flights\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Forms\Components\Repeater;


class FlightForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
             Wizard::make([
        Step::make('Flight Information')
          ->schema([
            TextInput::make('flight_number')
            ->required()
            ->unique(ignoreRecord: true),
            
            Select::make('airline_id')
            ->required()
            ->relationship('airline', 'name')
        ]),
         Step::make('Flight Segments')
           ->schema([
            Repeater::make('flight_segments')
            ->relationship('flightsegments')
            ->collapsed(false)
            ->minItems(1)
            ->schema([
              TextInput::make('sequence')
              ->numeric()
              ->required(),

              Select::make('airport_id')
              ->relationship('airport', 'name')
              ->required(),

              DateTimePicker::make('time')
              ->required(),
            ])
        ]),
          Step::make('Flight Class')
            ->schema([
            Repeater::make('flight_classes')
            ->relationship('flightclasses')
            ->collapsed(false)
            ->minItems(1)
            ->schema([
              Select::make('class_typ')
              ->options([
                'business' => 'Business',
                'economy' => 'Economy'
              ])
              ->required(),

              TextInput::make('price')
              ->required()
              ->numeric()
              ->prefix('IDR')
              ->minValue(0),


              TextInput::make('total_seats')
              ->required()
              ->minValue(1)
              ->numeric()
              ->label('Total Seats'),

              Select::make('faciliti')
              ->required()
              ->relationship('facilities', 'name')
              ->multiple()
            ])
        ]),
    ])->columnSpan(2)
  ]);
 }
}