<?php

namespace App\Filament\Resources\ServiceCategories\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class ServiceCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kategori')
                ->columnSpanFull()
                ->description('Kelola detail kategori beasiswa di sini.')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('name')
                            ->label('Nama Kategori')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Beasiswa S1 Luar Negeri')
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
                    ]),

                    TextInput::make('icon')
                        ->label('Icon Class')
                        ->placeholder('user, graduation-cap, map-pin, dll')
                        ->required()
                        ->helperText(new HtmlString('Cek pilihan icon di <a href="https://lucide.dev/icons" target="_blank" style="color: #primary; text-decoration: underline;">Lucide Dev</a>')),

                    RichEditor::make('description')
                        ->label('Deskripsi Kategori')
                        ->placeholder('Tulis detail kategori di sini...')
                        ->columnSpanFull()
                ])
            ]);
    }
}
