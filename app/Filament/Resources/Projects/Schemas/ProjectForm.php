<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('slug')
                    ->required(),
                TextInput::make('title_en')
                    ->required(),
                TextInput::make('title_id')
                    ->required(),
                TextInput::make('category')
                    ->required(),
                TextInput::make('year')
                    ->required(),
                TextInput::make('status')
                    ->required()
                    ->default('Completed'),
                Toggle::make('is_featured')
                    ->required(),
                Textarea::make('summary_en')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('summary_id')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('before_en')
                    ->columnSpanFull(),
                Textarea::make('before_id')
                    ->columnSpanFull(),
                Textarea::make('after_en')
                    ->columnSpanFull(),
                Textarea::make('after_id')
                    ->columnSpanFull(),
                Textarea::make('tech_stack')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('demo_url')
                    ->url(),
                TextInput::make('github_url')
                    ->url(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
