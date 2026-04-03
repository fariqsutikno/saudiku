<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;

class PostInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // Kolom Kiri (konten utama)
                Group::make([

                    // Hero: Thumbnail
                    Section::make()
                        ->schema([
                            ImageEntry::make('thumbnail')
                                ->label('')
                                ->extraImgAttributes([
                                    'alt'   => 'thumbnail',
                                    'style' => 'object-fit: cover; border-radius: 0.75rem; width: 100%;',
                                ])
                                ->columnSpanFull(),
                        ])
                        ->hidden(fn ($record) => blank($record?->thumbnail)),

                    // Judul & Meta singkat
                    Section::make()
                        ->schema([
                            TextEntry::make('title')
                                ->label('Judul Artikel')
                                ->size(TextSize::Large)
                                ->weight(FontWeight::Bold)
                                ->columnSpanFull(),

                            Grid::make(4)
                                ->schema([
                                    TextEntry::make('author.name')
                                        ->label('Penulis')
                                        ->icon('heroicon-o-user-circle')
                                        ->iconColor('primary')
                                        ->placeholder('Unknown'),

                                    TextEntry::make('published_at')
                                        ->label('Dipublish pada')
                                        ->icon('heroicon-o-calendar-days')
                                        ->iconColor('primary')
                                        ->date('d M Y')
                                        ->formatStateUsing(fn ($state) => $state ?
                                            $state->format('d M Y, H:i') . " ({$state->diffForHumans()})" :
                                            '-')
                                        ->placeholder('Postingan Belum Dipost'),

                                    TextEntry::make('view_count')
                                        ->label('Jumlah Dilihat')
                                        ->icon('heroicon-o-eye')
                                        ->iconColor('primary')
                                        ->numeric()
                                        ->suffix(' kali'),

                                    TextEntry::make('favorite_count_formatted')
                                        ->label('Jumlah Disimpan')
                                        ->icon('heroicon-o-bookmark')
                                        ->iconColor('primary')
                                        ->numeric()
                                        ->suffix(' kali'),
                                ]),

                            TextEntry::make('excerpt')
                                ->label('Ringkasan Singkat')
                                ->columnSpanFull()
                                ->placeholder('No excerpt provided.')
                                ->extraAttributes([
                                    'style' => 'font-style: italic; color: #6b7280; border-left: 4px solid #6366f1; padding-left: 1rem;',
                                ])
                                ->hidden(fn ($record) => blank($record?->excerpt)),

                            TextEntry::make('content')
                                ->label('Konten')
                                ->prose()
                                ->markdown()
                                ->columnSpanFull(),
                        ]),
                ])
                ->columnSpan(3),

                // Kolom Kanan (sidebar)
                Group::make([

                    // Status & Badge
                    Section::make('Post Info')
                        ->schema([
                            TextEntry::make('display_status')
                                ->label('Status')
                                ->badge(),

                            IconEntry::make('is_featured')
                                ->label('Apakah Difiturkan?')
                                ->boolean()
                                ->trueIcon('heroicon-o-star')
                                ->falseIcon('heroicon-o-star')
                                ->trueColor('warning')
                                ->falseColor('gray'),

                            TextEntry::make('postCategory.name')
                                ->label('Kategori')
                                ->badge()
                                ->color('info')
                                ->icon('heroicon-o-tag')
                                ->placeholder('Uncategorized'),

                            TextEntry::make('slug')
                                ->label('Live URL')
                                ->icon('heroicon-o-arrow-top-right-on-square')
                                ->formatStateUsing(fn (string $state) => url("/blog/{$state}"))
                                ->url(fn (string $state) => url("/blog/{$state}"))
                                ->openUrlInNewTab()
                                ->color('gray'),
                        ]),

                    // SEO
                    Section::make('SEO & Meta')
                        ->collapsible()
                        ->collapsed()
                        ->icon('heroicon-o-magnifying-glass')
                        ->schema([
                            TextEntry::make('meta_title')
                                ->label('Meta Title')
                                ->placeholder('-'),

                            TextEntry::make('meta_description')
                                ->label('Meta Description')
                                ->placeholder('-'),
                        ]),

                    // Timestamps
                    Section::make('Timestamps')
                        ->collapsible()
                        ->collapsed()
                        ->icon('heroicon-o-clock')
                        ->schema([
                            TextEntry::make('created_at')
                                ->label('Dibuat pada')
                                ->dateTime('d M Y, H:i')
                                ->formatStateUsing(fn ($state) => $state ?
                                    $state->format('d M Y, H:i') . " ({$state->diffForHumans()})" :
                                    '-')
                                ->icon('heroicon-o-plus-circle'),

                            TextEntry::make('updated_at')
                                ->label('Diupdate pada')
                                ->dateTime('d M Y, H:i')
                                ->formatStateUsing(fn ($state) => $state ?
                                    $state->format('d M Y, H:i') . " ({$state->diffForHumans()})" :
                                    '-')
                                ->icon('heroicon-o-pencil-square'),
                        ]),

                ])
                ->columnSpan(1),

            ])
            ->columns(4);
    }
}
