<?php

namespace App\Filament\Resources\Certifications\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CertificationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('issuer')
                    ->required(),
                TextInput::make('year')
                    ->required(),
                TextInput::make('category')
                    ->required(),
                TextInput::make('credential_url')
                    ->url(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
