<?php

namespace App\Filament\Resources\ResourceCategories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ResourceCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kategori')
                ->description('Kelola data kategori resource di sini.')
                ->columnSpanFull()
                ->schema([
                    TextInput::make('name')
                        ->label('Nama Kategori')
                        ->placeholder('Contoh: Ebook Panduan')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
                            $currentSlug = $get('slug');
                            if (blank($currentSlug) || $currentSlug === Str::slug($old)) {
                                $set('slug', Str::slug($state));
                            }
                        }),

                    TextInput::make('slug')
                        ->label('URL Slug')
                        ->placeholder('ebook-panduan')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255)
                        ->dehydrated()
                        ->helperText('Digunakan untuk tautan permanen (misal: /resource/nama-kategori/nama-resource).'),

                    Textarea::make('description')
                        ->label('Deskripsi')
                        ->placeholder('Jelaskan singkat tentang kategori ini...')
                        ->columnSpanFull()
                        ->rows(3),
                ])->columns(2),
            ]);
    }
}
