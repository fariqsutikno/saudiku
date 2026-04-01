<?php

namespace App\Filament\Resources\Universities\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class GalleriesRelationManager extends RelationManager
{
    protected static string $relationship = 'galleries';

    public function form(Schema $schema): Schema
    {
return $schema
        ->components([
            Section::make('Visual Content')
                ->description('Upload dan atur tampilan gambar di galeri.')
                ->schema([
                    FileUpload::make('photo_path')
                        ->label('Foto Universitas')
                        ->image()
                        ->directory('galleries')
                        ->imageEditor()
                        ->required()
                        ->columnSpanFull(),

                    TextInput::make('alt_text')
                        ->label('Alt Text')
                        ->placeholder('Contoh: Gedung utama Universitas XYZ')
                        ->helperText('Penting untuk SEO dan aksesibilitas.')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
                            $currentSlug = $get('slug');
                            if (blank($currentSlug) || $currentSlug === Str::slug($old)) {
                                $set('slug', Str::slug($state));
                            }
                        }),

                    TextInput::make('slug')
                        ->label('URL Slug')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Set $set, $state) => $set('slug', Str::slug($state)))
                        ->unique(ignoreRecord: true),

                    Textarea::make('caption')
                        ->label('Keterangan (Caption)')
                        ->placeholder('Tulis deskripsi singkat foto ini...')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),

            Section::make('Settings & Order')
                ->schema([
                    Grid::make(3)
                        ->schema([
                            Toggle::make('is_main')
                                ->label('Foto Utama')
                                ->helperText('Jadikan cover utama album.')
                                ->inline(false)
                                ->onColor('success'),

                            TextInput::make('sort_order')
                                ->label('Urutan Tampil')
                                ->numeric()
                                ->default(0)
                                ->prefix('No.')
                                ->helperText('Angka lebih kecil tampil duluan.'),
                        ]),
                ]),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('alt_text')
            ->columns([
                TextColumn::make('photo_path')
                    ->searchable(),
                TextColumn::make('alt_text')
                    ->searchable(),
                TextColumn::make('slug')
                    ->searchable(),
                TextColumn::make('caption')
                    ->searchable(),
                IconColumn::make('is_main')
                    ->boolean(),
                TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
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
