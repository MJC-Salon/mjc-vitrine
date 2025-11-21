<?php

namespace App\Filament\Resources\Information\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class InformationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('label')
                    ->label('Structure')
                    ->required(),
                TextInput::make('address')
                    ->label('Adresse postale')
                    ->required(),
                TextInput::make('cp')
                    ->label('Code postal')
                    ->required(),
                TextInput::make('city')
                    ->label('Ville')
                    ->required(),
                TextInput::make('tel')
                    ->label('Numéro de téléphone')
                    ->tel()
                    ->required(),
                TextInput::make('email')
                    ->label('Email de contact')
                    ->email()
                    ->required(),
                TextInput::make('hours')
                    ->label('Heures d\'ouverture')
                    ->required(),
            ]);
    }
}
