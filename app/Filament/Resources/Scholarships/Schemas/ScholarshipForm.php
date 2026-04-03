<?php

namespace App\Filament\Resources\Scholarships\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ScholarshipForm
{
    public static function configure(Schema $schema): Schema
    {
return $schema
            ->components([
                Grid::make(3)
                    ->columnSpanFull()
                    ->schema([
                        Section::make('Informasi Utama')
                            ->description('Detail nama dan deskripsi program beasiswa.')
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nama Beasiswa')
                                    ->placeholder('Contoh: Beasiswa Unggulan Saudiku')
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
                                    ->label('Slug')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(255),
        
                                RichEditor::make('description')
                                    ->label('Deskripsi')
                                    ->placeholder('Jelaskan detail beasiswa, syarat, dan ketentuan...')
                                    ->columnSpanFull(),
                            ])->columns(2)
                            ->columnSpan(2),
        
                        Section::make('Timeline & Pendaftaran')
                            ->description('Atur periode pendaftaran dan link eksternal.')
                            ->schema([
                                DatePicker::make('opened_at')
                                    ->label('Pendaftaran Buka')
                                    ->displayFormat('d M Y')
                                    ->native(false)
                                    ->required(),
        
                                DatePicker::make('deadline')
                                    ->label('Deadline Pendaftaran')
                                    ->displayFormat('d M Y')
                                    ->native(false)
                                    ->required()
                                    ->after('opened_at'),
        
                                TextInput::make('registration_url')
                                    ->label('Link Pendaftaran')
                                    ->url()
                                    ->placeholder('https://...')
                                    ->columnSpanFull(),
        
                                Toggle::make('is_archive')
                                    ->label('Arsipkan Beasiswa')
                                    ->columnSpanFull()
                                    ->helperText('Aktifkan jika beasiswa sudah tidak berlaku atau ingin disembunyikan.')
                                    ->default(false)
                                    ->onColor('warning'),
                            ])->columns(2)
                            ->columnSpan(1),
                    ]),

                    Section::make('Cakupan Universitas')
                    ->columnSpanFull()
                    ->description('Pilih universitas yang termasuk dalam program beasiswa ini.')
                    ->schema([
                        CheckboxList::make('universities')
                            ->label('Daftar Universitas')
                            ->relationship('universities', 'name')
                            ->searchable()
                            ->bulkToggleable()
                            ->gridDirection('vertical') 
                            ->columns(3),
                    ])
                    ->collapsible(),
            ]);
    }
}
