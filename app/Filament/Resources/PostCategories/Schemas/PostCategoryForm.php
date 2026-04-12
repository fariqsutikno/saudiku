<?php

namespace App\Filament\Resources\PostCategories\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Kategori')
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
        
                        RichEditor::make('description')
                            ->label('Deskripsi Kategori')
                            ->placeholder('Tulis detail kategori di sini...')
                            ->columnSpanFull(),
        
                        Toggle::make('is_active')
                            ->label('Aktifkan')
                            ->default(true)
                            ->onColor('success'),
                    ]),
            ]);
    }
}
