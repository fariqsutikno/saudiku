<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Enums\PostStatus;
use App\Filament\Resources\Posts\PostResource;
use App\Models\Post;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\DateTimePicker;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        // Kalau mau create, pilihannya kan cuma 2: publish sekarang, simpan, atau jadwalkan
        return [
            Action::make('publish')
                ->label('Publish Sekarang')
                ->color('success')
                ->icon('heroicon-o-paper-airplane')
                ->action(function ($livewire) {
                    $formData = $livewire->form->getState();

                    Post::create([
                        ...$formData,
                        'status' => PostStatus::PUBLISHED,
                        'published_at' => $data['published_at'],
                        'author_id' => auth()->id(),
                    ]);
                    Notification::make()->title('Artikel berhasil diterbitkan!')->success()->send();
                })
                ->requiresConfirmation(),

            Action::make('schedule')
                ->label('Jadwalkan')
                ->color('info')
                ->icon('heroicon-o-calendar')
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
                ->action(function (array $data, $livewire) {
                    $formData = $livewire->form->getState();

                    Post::create([
                        ...$formData,
                        'status' => PostStatus::PUBLISHED,
                        'published_at' => $data['published_at'],
                        'author_id' => auth()->id(),
                    ]);
                    Notification::make()->title('Artikel berhasil dijadwalkan!')->success()->send();
                }),

            ActionGroup::make([
                Action::make('save')
                    ->color('primary')
                    ->label('Simpan')
                    ->icon('heroicon-o-document-check')
                    ->action(fn () => $this->save()),
            ]),
        ];
    }
}
