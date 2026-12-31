<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title_en')
                    ->label('Judul (EN)')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (?string $state, Set $set) => $set('slug', Str::slug((string) $state))),
                TextInput::make('title_id')
                    ->label('Judul (ID)')
                    ->required(),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('category')
                    ->required(),
                TextInput::make('year')
                    ->required(),
                Select::make('status')
                    ->required()
                    ->options([
                        'Completed' => 'Completed',
                        'In Progress' => 'In Progress',
                        'Archived' => 'Archived',
                    ])
                    ->default('Completed'),
                Toggle::make('is_featured')
                    ->label('Tampilkan di Featured Projects'),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
                Textarea::make('summary_en')
                    ->label('Ringkasan (EN)')
                    ->rows(3)
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('summary_id')
                    ->label('Ringkasan (ID)')
                    ->rows(3)
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('before_en')
                    ->label('Masalah / Before (EN)')
                    ->rows(2)
                    ->columnSpanFull(),
                Textarea::make('before_id')
                    ->label('Masalah / Before (ID)')
                    ->rows(2)
                    ->columnSpanFull(),
                Textarea::make('after_en')
                    ->label('Solusi / After (EN)')
                    ->rows(2)
                    ->columnSpanFull(),
                Textarea::make('after_id')
                    ->label('Solusi / After (ID)')
                    ->rows(2)
                    ->columnSpanFull(),
                TagsInput::make('tech_stack')
                    ->label('Tech Stack')
                    ->placeholder('Ketik teknologi lalu Enter')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('demo_url')
                    ->url(),
                TextInput::make('github_url')
                    ->url(),
            ]);
    }
}
