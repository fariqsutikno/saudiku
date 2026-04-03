<?php

namespace App\Filament\Resources\Scholarships\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ScholarshipsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Beasiswa')
                    ->searchable()
                    ->wrap(),

                TextColumn::make('opened_at')
                    ->label('Pendaftaran Buka')
                    ->date('d M Y')
                    ->sortable()
                    ->color('success')
                    ->description(fn ($record) => $record->opened_at?->diffForHumans()),

                TextColumn::make('deadline')
                    ->label('Deadline')
                    ->date('d M Y')
                    ->sortable()
                    ->color('danger')
                    ->weight('bold')
                    ->description(fn ($record) => $record->opened_at?->diffForHumans()),

                ToggleColumn::make('is_archived')
                    ->label('Arsipkan')
                    ->alignCenter()
                    ->onColor('warning')
                    ->offColor('gray'),

                TextColumn::make('registration_url')
                    ->label('Link Daftar')
                    ->icon('heroicon-o-link')
                    ->color('primary')
                    ->limit(30)
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Input Pada')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Terakhir Update')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
