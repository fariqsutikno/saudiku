<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->columnSpanFull()
                    ->schema([
                        Section::make('Informasi Utama')
                            ->columnSpan(2)
                            ->schema([
                                Select::make('service_category_id')
                                    ->label('Kategori Layanan')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required(),

                                TextInput::make('title')
                                    ->label('Nama Layanan')
                                    ->placeholder('Contoh: Terjemah Ijazah Paket Super')
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
                                        $currentSlug = $get('slug');
                                        if (blank($currentSlug) || $currentSlug === Str::slug($old)) {
                                            $set('slug', Str::slug($state));
                                        }
                                    }),

                                TextInput::make('slug')
                                    ->placeholder('terjemah-ijazah-paket-super')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->helperText('Otomatis terisi dari judul, tapi kamu dapat mengubahnya manual'),

                                Textarea::make('excerpt')
                                    ->label('Ringkasan Singkat')
                                    ->placeholder('Tampilkan 1-2 kalimat pemikat yang muncul di kartu layanan atau hasil pencarian Google.')
                                    ->rows(2)
                                    ->columnSpanFull(),

                                RichEditor::make('description')
                                    ->label('Deskripsi Lengkap')
                                    ->placeholder('Jelaskan detail prosedur, apa saja yang didapat, hingga estimasi waktu pengerjaan di sini...')
                                    ->required()
                                    ->columnSpanFull(),
                            ]),

                        Group::make()
                            ->schema([
                                Section::make('Thumbnail')
                                    ->columnSpan(1)
                                    ->schema([
                                        FileUpload::make('thumbnail')
                                            ->required()
                                            ->label('Thumbnail')
                                            ->image()
                                            ->imageEditor()
                                            ->imagePreviewHeight('250')
                                            ->disk('public')
                                            ->directory('services')
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->maxSize(2048)
                                            ->helperText('Gunakan file PNG, JPG, atau WebP maks. 2MB. Foto kamu akan otomatis dioptimasi ke format WebP supaya loading lebih cepat.')
                                            ->openable()
                                            ->downloadable()
                                            ->previewable(true)
                                            ->columnSpanFull()
                                            ->saveUploadedFileUsing(function ($file, $get) {
                                                $title = $get('title') ?? 'service-' . Str::random(5);
                                                $newFileName = Str::slug($title) . '-' . time() . '.webp';
                                                $path = "services/{$newFileName}";

                                                $manager = new ImageManager(new Driver());
                                                
                                                $image = $manager->decode($file->getRealPath());
                                                $encoded = $image->encodeUsingMediaType('image/webp', quality: 80);

                                                Storage::disk('public')->put($path, $encoded);

                                                return $path;
                                            }),
                                    ]),

                                Section::make('Detail Harga')
                                    ->columnSpan(1)
                                    ->schema([
                                        Select::make('is_starting_price')
                                            ->label('Jenis Harga')
                                            ->options([
                                                true => 'Mulai Dari',
                                                false => 'Harga Tetap',
                                            ])
                                            ->default(false)
                                            ->required()
                                            ->native(false),

                                        TextInput::make('price')
                                            ->label('Harga')
                                            ->placeholder('Misal: 150000 (tulis angka saja)')
                                            ->numeric()
                                            ->prefix('Rp')
                                            ->required(),

                                        TextInput::make('price_note')
                                            ->label('Catatan Harga')
                                            ->placeholder('Misal: Per berkas'),

                                        Toggle::make('is_active')
                                            ->label('Aktifkan Layanan')
                                            ->default(true),

                                        Toggle::make('is_featured')
                                            ->label('Layanan Unggulan'),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
