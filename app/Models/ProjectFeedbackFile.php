<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ProjectFeedbackFile extends Model
{
    protected $table = 'project_feedback_files';

    protected $fillable = [
        'project_feedback_id',
        'nombre',
        'archivo',
        'tipo',
        'tamano',
    ];

    public function feedback(): BelongsTo
    {
        return $this->belongsTo(ProjectFeedback::class, 'project_feedback_id');
    }

    public function getUrlAttribute(): string
    {
        return Storage::url($this->archivo);
    }

    public function getEsImagenAttribute(): bool
    {
        return str_starts_with((string) $this->tipo, 'image/');
    }

    public function getEsVideoAttribute(): bool
    {
        return str_starts_with((string) $this->tipo, 'video/');
    }

    public function getIconoAttribute(): string
    {
        return match (true) {
            $this->es_imagen => 'fa-file-image',
            $this->es_video => 'fa-file-video',
            str_contains((string) $this->tipo, 'pdf') => 'fa-file-pdf',
            str_contains((string) $this->tipo, 'word') || str_contains((string) $this->tipo, 'doc') => 'fa-file-word',
            str_contains((string) $this->tipo, 'excel') || str_contains((string) $this->tipo, 'sheet') => 'fa-file-excel',
            default => 'fa-file',
        };
    }

    public function getTamanoFormateadoAttribute(): string
    {
        $bytes = (int) $this->tamano;
        if ($bytes < 1024) {
            return $bytes.' B';
        }
        if ($bytes < 1048576) {
            return round($bytes / 1024, 1).' KB';
        }

        return round($bytes / 1048576, 1).' MB';
    }
}
