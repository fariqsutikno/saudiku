<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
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

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->columnSpanFull()
                    ->schema([
                        Group::make()
                            ->columnSpan(2)
                            ->schema([
                                Section::make('Konten Artikel')
                                    ->description('Tulis judul dan isi artikel lo di sini.')
                                    ->schema([
                                        TextInput::make('title')
                                            ->label('Judul Artikel')
                                            ->required()
                                            ->autocapitalize('words')
                                            ->placeholder('Contoh: Panduan Lengkap Beasiswa Timur Tengah')
                                            ->live(onBlur: true)
                                            ->maxLength(255)
                                            ->columnSpanFull()
                                            ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
                                                // Otomatis generate Slug dari Judul
                                                $currentSlug = $get('slug');
                                                if (blank($currentSlug) || $currentSlug === Str::slug($old)) {
                                                    $set('slug', Str::slug($state));
                                                }

                                                // Otomatis generate Meta Title
                                                $currentMeta = $get('meta_title');
                                                if (blank($currentMeta) || $currentMeta === $old) {
                                                    $set('meta_title', $state . ' | Saudiku');
                                                }
                                            }),

                                        Textarea::make('excerpt')
                                            ->label('Ringkasan Singkat')
                                            ->placeholder('Tampilkan 1-2 kalimat pemikat yang muncul di kartu layanan atau hasil pencarian Google.')
                                            ->rows(3)
                                            ->columnSpanFull(),

                                        RichEditor::make('content')
                                            ->label('Isi Artikel')
                                            ->required()
                                            ->placeholder('Mulai nulis artikel keren lo di sini...')
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Media Pendukung')
                                    ->description('Visual utama buat artikel lo.')
                                    ->schema([
                                        FileUpload::make('thumbnail')
                                            ->label('Gambar Thumbnail')
                                            ->image()
                                            ->imageEditor()
                                            ->imageAspectRatio('16:9')
                                            ->automaticallyCropImagesToAspectRatio()
                                            ->imagePreviewHeight('250')
                                            ->disk('public')
                                            ->directory('posts/thumbnails')
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->maxSize(2048)
                                            ->helperText('Gunakan file PNG, JPG, atau WebP maks. 2MB. Gambar akan otomatis di-crop (16:9) dan dioptimasi ke WebP biar web makin ngebut.')
                                            ->openable()
                                            ->downloadable()
                                            ->previewable(true)
                                            ->saveUploadedFileUsing(function ($file, $get) {
                                                $name = $get('title') ?? 'thumb-' . Str::random(5); 
                                                $newFileName = Str::slug($name) . '-' . time() . '.webp';
                                                $path = "posts/thumbnails/{$newFileName}";

                                                $manager = new ImageManager(new Driver());
                                                
                                                $image = $manager->decode($file->getRealPath());
                                                $encoded = $image->encodeUsingMediaType('image/webp', quality: 80);

                                                Storage::disk('public')->put($path, $encoded);

                                                return $path;
                                            })
                                            ->columnSpanFull(),
                                            
                                        TextInput::make('thumbnail_alt')
                                            ->label('Teks Alternatif (Alt Text)')
                                            ->placeholder('Contoh: Gedung Perkuliahan NBU')
                                            ->helperText('Deskripsi gambar untuk aksesibilitas dan SEO')
                                            ->columnSpanFull(),
                                    ])
                                    ->collapsible(),
                            ]),

                        Group::make()
                            ->columnSpan(1)
                            ->schema([
                                Section::make('Informasi Post')
                                    ->visible(fn ($record) => $record !== null)
                                    ->schema([
                                        Grid::make(2)
                                        ->schema([
                                                TextEntry::make('author.name')
                                                    ->label('Penulis')
                                                    ->icon('heroicon-o-user-circle'),

                                                TextEntry::make('display_status')
                                                    ->label('Status')
                                                    ->badge(),

                                                TextEntry::make('view_count')
                                                    ->label('Dilihat')
                                                    ->suffix(' kali'),

                                                TextEntry::make('favorite_count_formatted')
                                                    ->label('Disimpan')
                                                    ->suffix(' kali'),
                                        ]),

                                        TextEntry::make('published_at')
                                            ->label('Jadwal Tayang')
                                            ->dateTime('d M Y, H:i')
                                            ->formatStateUsing(fn ($state) => $state ?
                                                $state->format('d M Y, H:i') . " ({$state->diffForHumans()})" :
                                                '-')
                                            ->placeholder('Belum dijadwalkan'),

                                        TextEntry::make('created_at')
                                            ->label('Dibuat')
                                            ->dateTime('d M Y, H:i')
                                            ->formatStateUsing(fn ($state) => $state ?
                                                $state->format('d M Y, H:i') . " ({$state->diffForHumans()})" :
                                                '-'),

                                        TextEntry::make('updated_at')
                                            ->label('Update Terakhir')
                                            ->dateTime('d M Y, H:i')
                                            ->formatStateUsing(fn ($state) => $state ?
                                                $state->format('d M Y, H:i') . " ({$state->diffForHumans()})" :
                                                '-'),
                                    ]),

                                Section::make('Klasifikasi')
                                    ->schema([
                                        Select::make('post_category_id')
                                            ->label('Kategori')
                                            ->relationship('category', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->required(),
                                    ]),

                                Section::make('SEO & Konfigurasi')
                                    ->schema([
                                        Toggle::make('is_featured')
                                            ->label('Artikel Pilihan (Featured)')
                                            ->default(false),

                                        TextInput::make('slug')
                                            ->label('Slug URL')
                                            ->required()
                                            ->unique(ignoreRecord: true)
                                            ->helperText('Digunakan untuk tautan permanen (misal: /blog/judul-artikel)'),
                                            
                                        TextInput::make('meta_title')
                                            ->label('Judul Meta (SEO)')
                                            ->helperText('Judul yang akan muncul di mesin pencari'),
                                            
                                        Textarea::make('meta_description')
                                            ->label('Deskripsi Meta (SEO)')
                                            ->helperText('Masukkan deskripsi singkat untuk hasil pencarian Google (Saran: 150-160 karakter)')
                                            ->rows(3),
                                    ])
                                    ->collapsible(),
                            ]),
                    ]),
            ]);
    }
}
