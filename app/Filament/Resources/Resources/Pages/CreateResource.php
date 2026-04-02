<?php

namespace App\Filament\Resources\Resources\Pages;

use App\Filament\Resources\Resources\ResourceResource;
use Filament\Resources\Pages\CreateRecord;

class CreateResource extends CreateRecord
{
    protected static string $resource = ResourceResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if ($data['upload_method'] === 'upload') {
            $data['file_path'] = $data['temp_upload'];
        } else {
            $data['file_path'] = $data['temp_link'];
        }

        return $data;
    }
}
