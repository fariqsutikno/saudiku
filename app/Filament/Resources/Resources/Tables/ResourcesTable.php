<?php

namespace App\Filament\Resources\Resources\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class ResourcesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultGroup('category.name')
            ->groups([
                Group::make('category.name')
                    ->label('Kategori Unduhan')
                    ->collapsible(),
            ])
            ->columns([
                TextColumn::make('title')
                    ->label('Nama Resource')
                    ->description(function ($record) {
                            return $record->description 
                                ? str($record->description)->limit(50) 
                                : 'Tanpa deskripsi tambahan.';
                        })
                    ->searchable()
                    ->sortable(),

                TextColumn::make('file_path')
                    ->label('Info File')
                    ->formatStateUsing(fn ($record) => strtoupper($record->file_extension) . " (" . $record->file_size . ")")
                    ->icon('heroicon-o-document')
                    ->color('gray')
                    ->description(fn ($record) => $record->file_path)
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('download_count')
                    ->label('Unduhan')
                    ->numeric()
                    ->alignCenter()
                    ->sortable()
                    ->badge()
                    ->color('info'),

                ToggleColumn::make('is_active')
                    ->label('Aktif')
                    ->alignCenter(),

                ToggleColumn::make('is_featured')
                    ->label('Unggulan')
                    ->alignCenter(),

                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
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
