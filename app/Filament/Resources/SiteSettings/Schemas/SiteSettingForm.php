<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SiteSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('about_p1_en')
                    ->label('About Me - Paragraf 1 (EN)')
                    ->rows(3)
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('about_p1_id')
                    ->label('About Me - Paragraf 1 (ID)')
                    ->rows(3)
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('about_p2_en')
                    ->label('About Me - Paragraf 2 (EN)')
                    ->rows(3)
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('about_p2_id')
                    ->label('About Me - Paragraf 2 (ID)')
                    ->rows(3)
                    ->required()
                    ->columnSpanFull(),
                TagsInput::make('core_skills')
                    ->label('Core Tech Stack & Skills')
                    ->placeholder('Ketik skill lalu Enter')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
