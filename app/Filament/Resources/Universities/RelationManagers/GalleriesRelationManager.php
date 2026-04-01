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
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class GalleriesRelationManager extends RelationManager
{
    protected static string $relationship = 'galleries';
    protected static ?string $title = 'Galeri Foto';

    public function form(Schema $schema): Schema
    {
return $schema
        ->components([
            Section::make('Visual Content')
                ->description('Upload dan atur tampilan gambar di galeri.')
                ->schema([
                    FileUpload::make('photo_path')
                        ->required()
                        ->label('Foto Universitas')
                        ->image()
                        ->imageEditor()
                        ->imagePreviewHeight('250')
                        ->disk('public')
                        ->directory('universities/galleries')
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize(2048)
                        ->helperText('Gunakan file PNG, JPG, atau WebP maks. 2MB. Foto kamu akan otomatis dioptimasi ke format WebP supaya loading lebih cepat.')
                        ->openable()
                        ->downloadable()
                        ->previewable(true)
                        ->columnSpanFull()
                        ->saveUploadedFileUsing(function ($file, $get) {
                            $alt_text = $get('alt_text') ?? 'photo-' . Str::random(5);
                            $newFileName = Str::slug($alt_text) . '-' . time() . '.webp';
                            $path = "universities/galleries/{$newFileName}";

                            $manager = new ImageManager(new Driver());
                            
                            $image = $manager->decode($file->getRealPath());
                            $encoded = $image->encodeUsingMediaType('image/webp', quality: 80);

                            Storage::disk('public')->put($path, $encoded);

                            return $path;
                        }),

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
            ->contentGrid([
                'md' => 2,
                'xl' => 3,
            ])
            ->columns([
                Stack::make([
                    ImageColumn::make('photo_path')
                        ->label('Preview')
                        ->disk('public')
                        ->extraImgAttributes([
                            'class' => 'object-cover w-full rounded-t-xl',
                        ]),
                    
                    Stack::make([
                        TextColumn::make('is_main')
                            ->formatStateUsing(fn ($state) => $state ? '⭐ Foto Utama' : '')
                            ->badge()
                            ->color('warning')
                            ->visible(fn ($record) => $record?->is_main ?? false)
                            ->grow(false),

                        TextColumn::make('alt_text')
                            ->weight('bold')
                            ->searchable()
                            ->limit(30),
                        
                        TextColumn::make('caption')
                            ->size('sm')
                            ->color('gray')
                            ->limit(50),
                    ]),
                ])->extraAttributes([
                    'class' => 'bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700',
                ]),
            ])
            ->defaultSort('sort_order', 'asc')
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Tambahkan Foto')
                    ->modalHeading('Tambah Foto Baru'),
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
