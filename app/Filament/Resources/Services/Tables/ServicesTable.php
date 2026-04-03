<?php

namespace App\Filament\Resources\Services\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class ServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultGroup('category.name')
            ->defaultSort('sort_order', 'asc')
            ->groups([
                Group::make('category.name')
                    ->label('Kategori Layanan')
                    ->collapsible(),
            ])
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('title')
                    ->label('Nama Layanan')
                    ->description(fn ($record) => $record->slug)
                    ->searchable()
                    ->limit(50)
                    ->tooltip(fn ($record): string => $record->title),

                TextColumn::make('price')
                    ->label('Harga')
                    ->sortable()
                    ->formatStateUsing(function ($record, $state) {
                        // Logika konversi ke format 'K'
                        $formattedPrice = $state >= 1000 
                            ? number_format($state / 1000, 0, ',', '.') . 'K' 
                            : number_format($state, 0, ',', '.');

                        // Cek status is_starting_price
                        $prefix = $record->is_starting_price ? 'Mulai ' : '';

                        return $prefix . 'Rp' . $formattedPrice;
                    }),

                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->alignCenter()
                    ->sortable(),

                ToggleColumn::make('is_active')
                    ->label('Aktif')
                    ->alignCenter(),

                ToggleColumn::make('is_featured')
                    ->label('Unggulan')
                    ->alignCenter(),

                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Diubah Pada')
                    ->dateTime('d M Y H:i')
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
