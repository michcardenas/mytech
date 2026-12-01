<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectFeedback extends Model
{
    protected $table = 'project_feedbacks';

    protected $fillable = [
        'internal_project_id',
        'texto',
        'autor',
        'tipo',
        'estado',
        'resuelto_at',
    ];

    protected $casts = [
        'resuelto_at' => 'datetime',
    ];

    /** Estados del detalle de entrega, en orden, con etiqueta y color. */
    public const ESTADOS = [
        'pendiente' => ['label' => 'Pendiente',   'color' => '#B45309', 'bg' => '#FEF3C7'],
        'en_revision' => ['label' => 'En revisión', 'color' => '#1D4ED8', 'bg' => '#DBEAFE'],
        'resuelto' => ['label' => 'Resuelto',    'color' => '#166534', 'bg' => '#DCFCE7'],
    ];

    /** Tipo de detalle: qué clase de ajuste reporta el cliente. */
    public const TIPOS = [
        'falta' => ['label' => 'Falta algo', 'color' => '#B45309', 'bg' => '#FEF3C7', 'icon' => 'fa-circle-exclamation'],
        'error' => ['label' => 'Algo falla', 'color' => '#B91C1C', 'bg' => '#FEE2E2', 'icon' => 'fa-bug'],
        'cambio' => ['label' => 'Cambio / ajuste', 'color' => '#1D4ED8', 'bg' => '#DBEAFE', 'icon' => 'fa-pen'],
        'duda' => ['label' => 'Duda', 'color' => '#475569', 'bg' => '#F1F5F9', 'icon' => 'fa-circle-question'],
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(InternalProject::class, 'internal_project_id');
    }

    public function files(): HasMany
    {
        return $this->hasMany(ProjectFeedbackFile::class)->latest();
    }

    public function getEstadoLabelAttribute(): string
    {
        return self::ESTADOS[$this->estado]['label'] ?? $this->estado;
    }

    public function getTipoLabelAttribute(): string
    {
        return self::TIPOS[$this->tipo]['label'] ?? $this->tipo;
    }
}
