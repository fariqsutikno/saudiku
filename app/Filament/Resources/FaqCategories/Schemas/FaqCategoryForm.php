<?php

namespace App\Filament\Resources\FaqCategories\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class FaqCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kategori')
                    ->columnSpanFull()
                    ->description('Kelola detail kategori FAQ di sini.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Kategori')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Pemberkasan')
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
                                $currentSlug = $get('slug');
                                if (blank($currentSlug) || $currentSlug === Str::slug($old)) {
                                    $set('slug', Str::slug($state));
                                }
                            }),
        
                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
        
                        Toggle::make('is_active')
                            ->label('Aktifkan Kategori')
                            ->default(true),
                    ]),

                Section::make('FAQ')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('faqs')
                            ->label('List Pertanyaan & Jawaban')
                            ->relationship('faqs')
                            ->schema([
                                TextInput::make('question')
                                    ->label('Pertanyaan')
                                    ->required()
                                    ->maxLength(255),
        
                                RichEditor::make('answer')
                                    ->label('Jawaban')
                                    ->required(),
        
                                Toggle::make('is_active')
                                    ->label('Aktifkan Pertanyaan')
                                    ->default(true),
                            ])
                            ->orderColumn('sort_order')
                            ->collapsed()
                            ->itemLabel(fn (array $state): ?string => $state['question'] ?? null)
                    ]),
            ]);
    }
}
