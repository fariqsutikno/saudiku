<?php

namespace App\Filament\Resources\Universities\Schemas;

use App\Enums\UniversityCategory;
use App\Models\UniversityFacility;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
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
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class UniversityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(3)
                ->columnSpanFull()
                ->schema([
                    Group::make()
                        ->columnSpan(2)
                        ->schema([
                            Section::make('Informasi Utama')
                                ->description('Kelola data identitas kampus untuk ditampilkan di katalog.')
                                ->schema([
                                    TextInput::make('name')
                                        ->label('Nama Universitas')
                                        ->required()
                                        ->autocapitalize('words')
                                        ->placeholder('Contoh: King Saud University')
                                        ->live(onBlur: true)
                                        ->maxLength(255)
                                        ->columnSpanFull()
                                        ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
                                            $currentSlug = $get('slug');
                                            if (blank($currentSlug) || $currentSlug === Str::slug($old)) {
                                                $set('slug', Str::slug($state));
                                            }

                                            $currentMeta = $get('meta_title');
                                            if (blank($currentMeta) || $currentMeta === $old) {
                                                $set('meta_title', 'Profil ' . $state . ' | Saudiku - Pusat Informasi Beasiswa Saudi');
                                            }
                                        }),
                                    TextInput::make('city')
                                        ->label('Kota')
                                        ->placeholder('Contoh: Madinah')
                                        ->required()
                                        ->maxLength(255),
                                    FileUpload::make('logo')
                                        ->label('Logo Kampus')
                                        ->image()
                                        ->imageEditor()
                                        ->imageAspectRatio('1:1')
                                        ->automaticallyCropImagesToAspectRatio()
                                        ->imagePreviewHeight('250')
                                        ->disk('public')
                                        ->directory('universities/logos')
                                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                        ->maxSize(2048)
                                        ->helperText('Gunakan file PNG, JPG, atau WebP maks. 2MB. Logo kamu akan otomatis di-crop jadi kotak (1:1) dan dioptimasi ke format WebP supaya loading lebih cepat.')
                                        ->openable()
                                        ->downloadable()
                                        ->previewable(true)
                                        ->saveUploadedFileUsing(function ($file, $get) {
                                            $name = $get('name') ?? 'logo-' . Str::random(5);
                                            $newFileName = Str::slug($name) . '-' . time() . '.webp';
                                            $path = "universities/logos/{$newFileName}";

                                            $manager = new ImageManager(new Driver());
                                            
                                            $image = $manager->decode($file->getRealPath());
                                            $encoded = $image->encodeUsingMediaType('image/webp', quality: 80);

                                            Storage::disk('public')->put($path, $encoded);

                                            return $path;
                                        }),
                                    RichEditor::make('description')
                                        ->label('Profil Kampus')
                                        ->placeholder('Tuliskan sejarah singkat, keunggulan, atau fasilitas kampus...')
                                        ->columnSpanFull(),
                                ])
                                ->columns(2)
                                ->collapsible(),
                
                            Grid::make(2)
                                ->schema([
                                    Section::make('Link & Media Sosial')
                                        ->description('Tautkan link eksternal untuk memudahkan pendaftar melakukan riset mandiri.')
                                        ->schema([
                                            TextInput::make('website_url')
                                                ->label('Situs Resmi')
                                                ->prefixIcon(Heroicon::GlobeAlt)
                                                ->url()
                                                ->placeholder('https://ksu.edu.sa'),
                                            TextInput::make('link_map')
                                                ->label('Titik Lokasi (Google Maps)')
                                                ->prefixIcon(Heroicon::MapPin)
                                                ->url()
                                                ->placeholder('https://goo.gl/maps/...'),
                                            TextInput::make('instagram_url')
                                                ->label('Instagram Kampus')
                                                ->prefixIcon(Heroicon::AtSymbol)
                                                ->placeholder('username_ig'),
                                            TextInput::make('twitter_url')
                                                ->label('Twitter/X Kampus')
                                                ->prefixIcon(Heroicon::AtSymbol)
                                                ->placeholder('username_x'),
                                            TextInput::make('ppmi_instagram_url')
                                                ->label('Instagram PPMI (Persatuan Pelajar)')
                                                ->prefixIcon(Heroicon::AtSymbol)
                                                ->placeholder('ppmi_madinah'),
                                        ])
                                        ->collapsible(),

                                    Section::make('Fasilitas Kampus')
                                        ->description('Daftar fasilitas yang tersedia di kampus.')
                                        ->schema([
                                            CheckboxList::make('facilities')
                                                ->label('Fasilitas Kampus')
                                                ->relationship('facilities', 'name')
                                                ->searchable()
                                                ->bulkToggleable()
                                                ->columns(2)
                                                ->gridDirection('vertical')
                                                ->hintAction(
                                                    Action::make('add_facility')
                                                        ->label('Tambah Fasilitas')
                                                        ->icon('heroicon-m-plus')
                                                        ->color('primary')
                                                        ->schema([
                                                            TextInput::make('name')
                                                                ->label('Nama Fasilitas Baru')
                                                                ->required(),

                                                            TextInput::make('icon')
                                                                ->label('Icon Class')
                                                                ->placeholder('user, graduation-cap, map-pin, dll')
                                                                ->required()
                                                                ->helperText(new HtmlString('Cek pilihan icon di <a href="https://blade-ui-kit.com/blade-icons/" target="_blank" style="color: #primary; text-decoration: underline;">Blade Icons</a>')),
                                                        ])
                                                        ->action(function (array $data) {
                                                            UniversityFacility::create($data);
                                                        })
                                                        ->modalHeading('Tambah Fasilitas Baru')
                                                        ->modalWidth('md')
                                                ),
                                        ])
                                        ->collapsible(),
                                ]),


                            Grid::make(2)
                                ->schema([
                                    Section::make('Ranking')
                                        ->description('Data peringkat untuk kredibilitas kampus.')
                                        ->schema([
                                            TextInput::make('global_rank')
                                                ->label('Ranking Dunia')
                                                ->numeric()
                                                ->placeholder('100')
                                                ->prefix('#'),
                                            TextInput::make('country_rank')
                                                ->label('Ranking Nasional')
                                                ->numeric()
                                                ->placeholder('1')
                                                ->prefix('#'),
                                            TextInput::make('rank_source')
                                                ->label('Sumber Referensi')
                                                ->placeholder('Contoh: QS World University Rankings 2025')
                                                ->columnSpanFull(),
                                        ])
                                        ->columns(2)
                                        ->collapsible(),
                        
                                    Section::make('Kriteria & Program')
                                        ->description('Informasi krusial terkait kebijakan pendaftaran.')
                                        ->schema([
                                            Select::make('category')
                                                ->label('Kategori')
                                                ->options(UniversityCategory::class)
                                                ->required()
                                                ->columnSpanFull(),
                                            Select::make('requires_mahram')
                                                ->label('Wajib Mahram?')
                                                ->helperText('Pilih "Ya" jika pendaftar akhwat wajib memiliki mahram.')
                                                ->boolean()
                                                ->default(false),
                                            Select::make('has_language_program')
                                                ->label('Program Persiapan Bahasa (I’dad Lughawi)')
                                                ->helperText('Apakah tersedia kelas persiapan bahasa sebelum masuk kuliah?')
                                                ->boolean()
                                                ->default(false),
                                        ])
                                        ->columns(2)
                                        ->collapsible(),
                                ]),
                    ]),
        
                    Group::make()
                        ->columnSpan(1)
                        ->schema([
                            Section::make('Status & Publikasi')
                                ->schema([
                                    TextInput::make('slug')
                                        ->label('Slug URL')
                                        ->helperText('Digunakan untuk tautan permanen (misal: /universitas/king-saud-university).')
                                        ->required()
                                        ->unique(ignoreRecord: true)
                                        ->maxLength(255)
                                        ->live(onBlur: true),
                                    Toggle::make('is_active')
                                        ->label('Publikasikan')
                                        ->helperText('Aktifkan agar dapat dilihat oleh pengunjung web.')
                                        ->default(true),
                                    Toggle::make('is_featured')
                                        ->label('Rekomendasi Utama (Featured)')
                                        ->helperText('Tampilkan di bagian atas atau beranda.')
                                        ->default(false),
                                ]),

                            Section::make('SEO Meta')
                                ->description('Atur tampilan kampus di hasil pencarian Google.')
                                ->schema([
                                    TextInput::make('meta_title')
                                        ->label('Judul Meta (SEO)')
                                        ->placeholder('Nama Kampus - Beasiswa Arab Saudi')
                                        ->helperText('Judul yang muncul di hasil pencarian Google.')
                                        ->live(onBlur: true),
                                    Textarea::make('meta_description')
                                        ->label('Deskripsi Meta (SEO)')
                                        ->placeholder('Ringkasan singkat untuk hasil pencarian Google...')
                                        ->helperText('Ringkasan konten untuk Google (Saran: 150-160 karakter).')
                                        ->maxLength(160)
                                        ->rows(3),
                                ])
                                ->collapsible(),
                    ]),
                ]),
            ]);
    }
}
