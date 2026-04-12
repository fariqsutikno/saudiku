<?php

namespace App\Filament\Resources\Faculties\Pages;

use App\Filament\Resources\Faculties\FacultyResource;
use App\Filament\Resources\Universities\UniversityResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFaculty extends EditRecord
{
    protected static string $resource = FacultyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    public function getBreadcrumbs(): array
    {
        $resource = static::getResource();
        $university = $this->getRecord()->university;

        return [
            UniversityResource::getUrl() => UniversityResource::getBreadcrumb(),
            
            UniversityResource::getUrl('edit', ['record' => $university]) => $university->name,
            
            $resource::getUrl('edit', ['record' => $this->getRecord()]) => $this->getBreadcrumb(),
        ];
    }
}
