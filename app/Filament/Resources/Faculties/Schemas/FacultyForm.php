<?php

namespace App\Filament\Resources\Faculties\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FacultyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Fakultas')
                    ->description('Detail utama mengenai fakultas dan universitas naungannya.')
                    ->icon('heroicon-m-academic-cap')
                    ->schema([
                        Grid::make(2)
                            ->columnSpanFull()
                            ->schema([
                                Select::make('university_id')
                                    ->relationship('university', 'name')
                                    ->label('Universitas')
                                    ->placeholder('Pilih Universitas')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->native(false),

                                TextInput::make('name')
                                    ->label('Nama Fakultas')
                                    ->placeholder('Contoh: Fakultas Ilmu Komputer')
                                    ->required()
                                    ->maxLength(255),
                            ]),

                        RichEditor::make('description')
                            ->label('Profil Kampus')
                            ->placeholder('Tulis deskripsi singkat mengenai fakultas ini...')
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),
            ]);
    }
}
