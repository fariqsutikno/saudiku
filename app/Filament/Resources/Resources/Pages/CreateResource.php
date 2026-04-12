<?php

namespace App\Filament\Resources\Resources\Pages;

use App\Filament\Resources\Resources\ResourceResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CreateResource extends CreateRecord
{
    protected static string $resource = ResourceResource::class;
    private const BYTES_PER_KB = 1024;
    private const BYTES_PER_MB = 1048576;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if ($data['upload_method'] === 'link') {
            $data['file_path'] = $data['temp_link'];
        }

        if ($data['upload_method'] === 'upload') {
            $this->renameFile($data);
            $this->setFileSizeFromInput($data);
            $this->setFileExtensionFromInput($data);
        }

        unset($data['temp_upload'], $data['temp_link'], $data['upload_method']);
        return $data;
    }

    private function renameFile(array &$data): void
    {
        $oldPath = is_array($data['temp_upload'])
            ? array_values($data['temp_upload'])[0]
            : $data['temp_upload'];

        $extension = pathinfo($oldPath, PATHINFO_EXTENSION);
        $newFileName = Str::slug($data['title']) . '-' . time() . '.' . $extension;
        $newPath = "resource-files/{$newFileName}";

        Storage::disk('public')->move($oldPath, $newPath);

        $data['file_path'] = $newPath;
    }

    private function setFileSizeFromInput(array &$data): void
    {
        $fileSize = Storage::disk('public')->size($data['file_path']);
        $data['file_size'] = $fileSize >= self::BYTES_PER_MB
            ? number_format($fileSize / self::BYTES_PER_MB, 2) . ' MB'
            : number_format($fileSize / self::BYTES_PER_KB, 2) . ' KB';
    }

    private function setFileExtensionFromInput(array &$data): void
    {
        if ($data['upload_method'] === 'upload' && $data['file_path']) {
            $extension = pathinfo($data['file_path'], PATHINFO_EXTENSION);
            $data['file_extension'] = strtoupper($extension);
        }
    }
}
