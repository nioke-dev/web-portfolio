<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (?string $state, Set $set) => $set('slug', Str::slug((string) $state))),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                Select::make('category')
                    ->required()
                    ->options([
                        'Laravel' => 'Laravel',
                        'Flutter' => 'Flutter',
                        'DevOps' => 'DevOps',
                        'Database' => 'Database',
                        'Notes' => 'Notes',
                    ])
                    ->default('Notes'),
                TagsInput::make('tags')
                    ->placeholder('Tambah tag lalu Enter'),
                Textarea::make('excerpt')
                    ->rows(2)
                    ->columnSpanFull(),
                RichEditor::make('content')
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('is_published')
                    ->label('Publish ke Blog')
                    ->default(true),
                DateTimePicker::make('published_at')
                    ->default(now()),
            ]);
    }
}
