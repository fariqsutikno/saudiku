<?php

namespace App\Filament\Resources\Faculties\RelationManagers;

use App\Enums\DegreeLevel;
use App\Enums\Language;
use App\Enums\TargetGender;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProgramsRelationManager extends RelationManager
{
    protected static string $relationship = 'programs';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make()
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Program')
                            ->placeholder('Contoh: Teknik Informatika')
                            ->required()
                            ->columnSpanFull(),

                        Select::make('degree_level')
                            ->label('Jenjang')
                            ->options(DegreeLevel::class)
                            ->default('S1')
                            ->required(),

                        Select::make('language')
                            ->label('Bahasa Pengantar')
                            ->options(Language::class)
                            ->default('arabic')
                            ->required()
                            ->native(false),

                        Select::make('target_gender')
                            ->label('Target Gender')
                            ->options(TargetGender::class)
                            ->default('both')
                            ->required()
                            ->native(false),

                        Select::make('has_language_program')
                            ->label('Program Persiapan Bahasa (I’dad Lughawi)')
                            ->helperText('Apakah tersedia kelas persiapan bahasa sebelum masuk kuliah?')
                            ->boolean()
                            ->required()
                            ->native(false)
                            ->default(false),

                        RichEditor::make('description')
                            ->label('Deskripsi Program')
                            ->placeholder('Ceritakan keunggulan prodi, kurikulum singkat, atau prospek karier lulusannya...')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->heading('Daftar Program Studi')
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Program')
                    ->description(fn ($record) => str($record->description)->limit(50))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('degree_level')
                    ->label('Jenjang')
                    ->badge()
                    ->color(fn (DegreeLevel $state): string => match ($state->value) {
                            'S1' => 'info',
                            'S2' => 'warning',
                            'S3' => 'success',
                            default => 'gray',
                        }),

                TextColumn::make('language')
                    ->label('Bahasa')
                    ->badge()
                    ->color('gray'),

                IconColumn::make('has_language_prep')
                    ->label('Prep. Bahasa')
                    ->boolean()
                    ->alignCenter(),

                TextColumn::make('target_gender')
                    ->label('Gender')
                    ->formatStateUsing(fn (TargetGender $state): string => match ($state->value) {
                            'male' => 'Ikhwan',
                            'female' => 'Akhwat',
                            default => 'Semua',
                        })
                    ->badge()
                    ->icon(fn (TargetGender $state): string => match ($state->value) {
                            'male' => 'heroicon-m-user',
                            'female' => 'heroicon-m-user-minus',
                            default => 'heroicon-m-users',
                        }),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah Program Studi'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
