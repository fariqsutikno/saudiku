<?php

namespace App\Filament\Resources\Faqs\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->columnSpanFull()
                    ->schema([
                        Section::make('Detail Pertanyaan')
                            ->schema([
                                TextInput::make('question')
                                    ->label('Pertanyaan')
                                    ->required()
                                    ->maxLength(255),

                                RichEditor::make('answer')
                                    ->label('Jawaban')
                                    ->required(),
                            ])
                            ->columnSpan(2),

                        Section::make('Pengaturan')
                            ->schema([
                                Select::make('faq_category_id')
                                    ->label('Kategori')
                                    ->relationship('category', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->native(false),

                                Toggle::make('is_active')
                                    ->label('Aktifkan Kategori')
                                    ->default(true),
                            ])
                            ->columnSpan(1),
                    ]),
            ]);
    }
}
