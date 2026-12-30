<?php

namespace App\Filament\Resources\Experiences\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ExperienceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('slug')
                    ->required(),
                TextInput::make('company')
                    ->required(),
                TextInput::make('role_en')
                    ->required(),
                TextInput::make('role_id')
                    ->required(),
                TextInput::make('period')
                    ->required(),
                TextInput::make('location')
                    ->required(),
                Textarea::make('highlights_en')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('highlights_id')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
