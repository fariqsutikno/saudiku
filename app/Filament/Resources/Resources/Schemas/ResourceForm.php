<?php

namespace App\Filament\Resources\Resources\Schemas;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ResourceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->columnSpanFull()
                        ->schema([
                            Section::make('Informasi Utama')
                                ->description('Detail nama dan kategori resource.')
                                ->columnSpan(2)
                                ->schema([
                                    Grid::make(2)->schema([
                                        TextInput::make('title')
                                            ->label('Judul Unduhan')
                                            ->placeholder('Contoh: Panduan Lolos Beasiswa')
                                            ->required()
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
                                            ->helperText('Otomatis terisi dari judul.'),
                                    ]),

                                    Grid::make(2)->schema([
                                        Select::make('resource_category_id')
                                            ->label('Kategori Unduhan')
                                            ->relationship('category', 'name')
                                            ->required()
                                            ->searchable()
                                            ->preload(),

                                        Select::make('scholarship_id')
                                            ->label('Beasiswa Terkait')
                                            ->relationship('scholarship', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->helperText('Opsional, kosongkan jika untuk umum'),
                                    ]),

                                    RichEditor::make('description')
                                        ->label('Deskripsi Singkat')
                                        ->placeholder('Jelaskan isi file ini sedikit...')
                                        ->columnSpanFull(),
                                ]),

                            Section::make('Pengaturan & File')
                                ->description('Status dan metadata file.')
                                ->columnSpan(1)
                                ->schema([
                                    Radio::make('upload_method')
                                        ->label('Metode Input')
                                        ->options([
                                            'upload' => 'Upload Langsung',
                                            'link' => 'Link Eksternal (Gdrive/Lainnya)',
                                        ])
                                        ->default('upload')
                                        ->afterStateHydrated(function (Set $set, $record) {
                                            if ($record) {
                                                $method = filter_var($record->file_path, FILTER_VALIDATE_URL) ? 'link' : 'upload';
                                                $set('upload_method', $method);
                                            }
                                        })
                                        ->live()
                                        ->inline(),

                                    FileUpload::make('temp_upload')
                                        ->label('Upload File (Gambar/PDF/Lainnya)')
                                        ->disk('public')
                                        ->directory('resource-files')
                                        ->visible(fn (Get $get) => $get('upload_method') === 'upload')
                                        ->preserveFilenames()
                                        ->openable()
                                        ->downloadable()
                                        ->live()
                                        ->afterStateHydrated(function (Set $set, $record) {
                                            if ($record && !filter_var($record->file_path, FILTER_VALIDATE_URL)) {
                                                $set('temp_upload', $record->file_path);
                                            }
                                        }),

                                    TextInput::make('temp_link')
                                        ->label('Link File Eksternal')
                                        ->placeholder('https://drive.google.com/uc?id=XYZ...')
                                        ->url()
                                        ->visible(fn (Get $get) => $get('upload_method') === 'link')
                                        ->helperText('Pastikan link bersifat publik atau bisa diakses langsung.')
                                        ->live()
                                        ->suffixAction(
                                            Action::make('openLink')
                                                ->icon('heroicon-m-arrow-top-right-on-square')
                                                ->tooltip('Buka link di tab baru')
                                                ->visible(fn ($state) => filled($state))
                                                ->url(fn ($state) => $state)
                                                ->openUrlInNewTab(),
                                        )
                                        ->afterStateHydrated(function (Set $set, $record) {
                                            if ($record && filter_var($record->file_path, FILTER_VALIDATE_URL)) {
                                                $set('temp_link', $record->file_path);
                                            }
                                        })
                                        ->afterStateUpdated(function (Set $set, $state) {
                                            if ($state) {
                                                $set('file_extension', strtoupper(pathinfo($state, PATHINFO_EXTENSION)) ?: 'LINK');
                                            }
                                        }),

                                    Hidden::make('file_path'),

                                    Grid::make(2)->schema([
                                        TextInput::make('file_size')
                                            ->label('Ukuran')
                                            ->placeholder('2 MB')
                                            ->disabled(fn (get $get): bool => $get('upload_method') === 'upload')
                                            ->dehydrated(true)
                                            ->helperText(function (Get $get) {
                                                return $get('upload_method') === 'upload' 
                                                    ? 'Akan terisi otomatis' 
                                                    : 'Isi manual (Contoh: 2.5 MB).';
                                            }),

                                        TextInput::make('file_extension')
                                            ->label('Ekstensi')
                                            ->placeholder('PDF')
                                            ->disabled(fn (get $get): bool => $get('upload_method') === 'upload')
                                            ->dehydrated(true)
                                            ->helperText(function (Get $get) {
                                                return $get('upload_method') === 'upload' 
                                                    ? 'Akan terisi otomatis' 
                                                    : 'Isi manual (Contoh: PDF, ZIP).';
                                            }),
                                    ]),

                                    TextInput::make('download_count')
                                        ->label('Total Unduhan')
                                        ->numeric()
                                        ->default(0)
                                        ->prefix('Count:')
                                        ->disabled(),

                                    Grid::make(2)->schema([
                                        Toggle::make('is_active')
                                            ->label('Aktifkan')
                                            ->default(true)
                                            ->onColor('success'),

                                        Toggle::make('is_featured')
                                            ->label('Unggulan')
                                            ->onColor('warning'),
                                    ]),
                                ]),
                        ]),
            ]);
    }
}
