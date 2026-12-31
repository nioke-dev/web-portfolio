<?php

namespace App\Filament\Resources\Experiences\Schemas;

use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ExperienceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('company')
                    ->label('Perusahaan / Instansi')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (?string $state, Set $set) => $set('slug', Str::slug((string) $state))),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('role_en')
                    ->label('Jabatan (EN)')
                    ->required(),
                TextInput::make('role_id')
                    ->label('Jabatan (ID)')
                    ->required(),
                TextInput::make('period')
                    ->label('Periode (misal: Jul 2025 – Jan 2026)')
                    ->required(),
                TextInput::make('location')
                    ->label('Lokasi')
                    ->required(),
                TagsInput::make('highlights_en')
                    ->label('Poin Pencapaian (EN)')
                    ->placeholder('Tulis 1 poin lalu Enter')
                    ->required()
                    ->columnSpanFull(),
                TagsInput::make('highlights_id')
                    ->label('Poin Pencapaian (ID)')
                    ->placeholder('Tulis 1 poin lalu Enter')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
