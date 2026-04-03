<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Enums\PostStatus;
use App\Filament\Resources\Posts\PostResource;
use App\Models\Post;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditPost extends EditRecord
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        // Intinya logikanya gini:
        // Kalau dia masih draft, pilihannya mau publish sekarang atau jadwalkan
        // Kalau dia terjadwal, pilihannya mau publish sekarang atau ganti jadwal
        // Kalau dia udah dipublish, pilihannya arsipkan
        // Kalau dia udah diarsipkan, pilihannya kembalikan dari arsip
        return [
            Action::make('publish')
                ->label('Publish Sekarang')
                ->color('success')
                ->icon('heroicon-o-paper-airplane')
                ->visible(fn (Post $record): bool => 
                    $record->status === PostStatus::DRAFT ||
                    ($record->status === PostStatus::PUBLISHED && $record->published_at > now())
                )
                ->action(function () {
                    $this->record->update([
                        'status' => 'published',
                        'published_at' => now(),
                    ]);
                    $this->refreshFormData(['status', 'published_at']);
                    Notification::make()->title('Artikel berhasil diterbitkan!')->success()->send();
                })
                ->requiresConfirmation(),

            Action::make('schedule')
                ->label('Jadwalkan')
                ->color('info')
                ->icon('heroicon-o-calendar')
                ->visible(fn (Post $record): bool => $record->status === PostStatus::DRAFT)
                ->schema([
                    DateTimePicker::make('published_at')
                        ->label('Pilih Tanggal & Waktu Tayang')
                        ->placeholder('Pilih jadwal tayang...')
                        ->native(false)
                        ->displayFormat('l, d F Y, H:i')
                        ->format('Y-m-d H:i:00')
                        ->seconds(false)
                        ->minDate(now())
                        ->required()
                        ->helperText('Artikel akan tayang sesuai jadwal yang dipilih (WIB)')
                ])
                ->action(function (array $data) {
                    $this->record->update([
                        'status' => 'published',
                        'published_at' => $data['published_at'],
                    ]);
                    $this->refreshFormData(['status', 'published_at']);
                    Notification::make()->title('Artikel berhasil dijadwalkan!')->info()->send();
                }),

            Action::make('reschedule')
                ->label('Jadwalkan Ulang')
                ->color('info')
                ->icon('heroicon-o-calendar')
                ->visible(fn (Post $record): bool => 
                    $record->status === PostStatus::PUBLISHED
                    && $record->published_at > now()
                )
                ->fillForm(fn () => ['published_at' => $this->record->published_at])
                ->schema([
                    DateTimePicker::make('published_at')
                        ->label('Pilih Tanggal & Waktu Tayang')
                        ->placeholder('Pilih jadwal tayang...')
                        ->native(false)
                        ->displayFormat('l, d F Y, H:i')
                        ->format('Y-m-d H:i:00')
                        ->seconds(false)
                        ->minDate(now())
                        ->required()
                        ->helperText('Artikel akan tayang sesuai jadwal yang dipilih (WIB)')
                ])
                ->action(function (array $data) {
                    $this->record->update([
                        'status' => 'published',
                        'published_at' => $data['published_at'],
                    ]);
                    $this->refreshFormData(['status', 'published_at']);
                    Notification::make()->title('Artikel berhasil dijadwalkan ulang!')->info()->send();
                }),

            Action::make('archive')
                ->label('Arsipkan')
                ->color('danger')
                ->icon('heroicon-o-archive-box-arrow-down')
                ->visible(fn (Post $record): bool => 
                    $record->status === PostStatus::PUBLISHED
                    && $record->published_at < now()
                )
                ->action(function () {
                    $this->record->update([
                        'status' => 'archived',
                        'published_at' => null,
                    ]);
                    $this->refreshFormData(['status']);
                    Notification::make()->title('Artikel berhasil diarsipkan!')->danger()->send();
                })
                ->requiresConfirmation(),

            Action::make('restore')
                ->label('Keluarkan dari Arsip')
                ->color('success')
                ->icon('heroicon-o-paper-airplane')
                ->visible(fn (Post $record): bool => $record->status === PostStatus::ARCHIVED)
                ->action(function () {
                    $this->record->update([
                        'status' => 'published',
                        'published_at' => now(),
                    ]);
                    $this->refreshFormData(['status', 'published_at']);
                    Notification::make()->title('Artikel berhasil dikeluarkan dari arsip!')->success()->send();
                })
                ->requiresConfirmation(),

            ActionGroup::make([
                Action::make('save')
                    ->color('primary')
                    ->label('Simpan')
                    ->icon('heroicon-o-document-check')
                    ->action(fn () => $this->save()),
                ViewAction::make(),
                DeleteAction::make(),
            ]),
        ];
    }
}
