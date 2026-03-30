<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'slug', 'description', 'opened_at', 'deadline', 'is_archived', 'registration_url'])]

class Scholarship extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'opened_at' => 'date',
            'deadline' => 'date',
            'is_archived' => 'boolean',
        ];
    }

    public function getStatusPendaftaranAttribute(): string
    {
        if ($this->is_archived) return 'Arsip';

        $nowDate = now()->startOfDay();
        $startDate = $this->opened_at ? $this->opened_at->startOfDay() : null;
        $endDate = $this->deadline ? $this->deadline->startOfDay() : null;

        if ($startDate && $nowDate->lt($startDate)) return 'Coming Soon';
        if ($endDate && $nowDate->gt($endDate)) return 'Ditutup';
        return 'Dibuka';
    }

    public function getStatusColorAttribute(): string
    {
        $status = $this->status_pendaftaran;

        return match ($status) {
            'Coming Soon' => 'bg-blue-100 text-blue-800',
            'Dibuka' => 'bg-green-100 text-green-800',
            'Ditutup' => 'bg-red-100 text-red-800',
            'Arsip' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
