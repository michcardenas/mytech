<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InternalProject extends Model
{
    protected $fillable = [
        'nombre',
        'client_id',
        'developer_id',
        'vendedor_id',
        'comercial_user_id',
        'lead_id',
        'comision_tipo',
        'comision_valor',
        'cliente_nombre',
        'cliente_contacto',
        'cliente_email',
        'fuente',
        'fuente_url',
        'precio',
        'moneda',
        'tasa_cambio_estimada',
        'estado',
        'fecha_inicio',
        'fecha_entrega',
        'fecha_facturacion',
        'notas_facturacion',
        'descripcion',
        'notas',
        'desarrollador_nombre',
        'desarrollador_email',
        'desarrollador_pago',
        'desarrollador_moneda',
        'es_recurrente',
        'es_bolsa_horas',
        'horas_totales',
        'valor_hora',
        'puntos_acuerdo',
        'mostrar_seguimiento_cliente',
        'repo_url',
        'url_produccion',
        'url_pruebas',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'tasa_cambio_estimada' => 'decimal:2',
        'desarrollador_pago' => 'decimal:2',
        'comision_valor' => 'decimal:2',
        'fecha_inicio' => 'date',
        'fecha_entrega' => 'date',
        'fecha_facturacion' => 'date',
        'es_recurrente' => 'boolean',
        'es_bolsa_horas' => 'boolean',
        'mostrar_seguimiento_cliente' => 'boolean',
        'horas_totales' => 'decimal:2',
        'valor_hora' => 'decimal:2',
        'puntos_acuerdo' => 'array',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function developer()
    {
        return $this->belongsTo(Developer::class);
    }

    /** Equipo de desarrolladores del proyecto (multi-dev, tablero de tareas). */
    public function equipo()
    {
        return $this->belongsToMany(Developer::class, 'internal_project_developer')
            ->withTimestamps();
    }

    /** Tareas del tablero (Kanban) del proyecto. */
    public function tasks()
    {
        return $this->hasMany(ProjectTask::class)->orderBy('orden')->orderBy('id');
    }

    /** Areas / modulos para agrupar y filtrar las tareas del tablero. */
    public function areas()
    {
        return $this->hasMany(ProjectArea::class)->orderBy('orden')->orderBy('id');
    }

    public function vendedor()
    {
        return $this->belongsTo(Vendedor::class);
    }

    public function comercial()
    {
        return $this->belongsTo(User::class, 'comercial_user_id');
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function gestionPayments()
    {
        return $this->hasMany(GestionPayment::class);
    }

    public function getTotalPagadoGestionAttribute()
    {
        return $this->gestionPayments->sum('monto');
    }

    public function getSaldoPendienteGestionAttribute()
    {
        return max((float) $this->comision_calculada - (float) $this->total_pagado_gestion, 0);
    }

    /**
     * Comisión calculada del vendedor, en la moneda del proyecto.
     * Si tipo = 'monto' → devuelve el valor tal cual.
     * Si tipo = 'porcentaje' → calcula % sobre el precio total del proyecto.
     */
    public function getComisionCalculadaAttribute(): float
    {
        if (! $this->comision_tipo || ! $this->comision_valor) {
            return 0.0;
        }

        if ($this->comision_tipo === 'monto') {
            return (float) $this->comision_valor;
        }

        return round((float) $this->precio * ((float) $this->comision_valor / 100), 2);
    }

    public function payments()
    {
        return $this->hasMany(ProjectPayment::class);
    }

    public function bolsaMovimientos()
    {
        return $this->hasMany(BolsaMovimiento::class);
    }

    public function developerPayments()
    {
        return $this->hasMany(DeveloperPayment::class);
    }

    public function expenses()
    {
        return $this->hasMany(ProjectExpense::class);
    }

    public function getTotalGastosAttribute()
    {
        return $this->expenses->sum('monto');
    }

    public function files()
    {
        return $this->hasMany(ProjectFile::class);
    }

    /** Detalles / feedback del cliente para la fase de entrega. */
    public function feedbacks()
    {
        return $this->hasMany(ProjectFeedback::class)->latest();
    }

    /** Cantidad de detalles de entrega sin resolver. */
    public function getFeedbackPendientesAttribute(): int
    {
        return $this->feedbacks->where('estado', '!=', 'resuelto')->count();
    }

    /** El proyecto está listo para entregar: 100% de avance y sin detalles pendientes. */
    public function getListoParaEntregaAttribute(): bool
    {
        return $this->avance >= 100 && $this->feedback_pendientes === 0;
    }

    public function getTotalPagadoAttribute()
    {
        return $this->payments->sum('monto');
    }

    public function getTotalRecibidoCopAttribute()
    {
        return $this->payments->sum(function ($p) {
            return $p->monto_recibido_cop ?? ($this->moneda === 'COP' ? $p->monto : 0);
        });
    }

    public function getTotalPagadoDevAttribute()
    {
        return $this->developerPayments->sum('monto');
    }

    public function getSaldoPendienteDevAttribute()
    {
        return ($this->desarrollador_pago ?? 0) - $this->total_pagado_dev;
    }

    public function getUtilidadAttribute()
    {
        return $this->total_recibido_cop - $this->total_pagado_dev - $this->total_gastos;
    }

    public function getSaldoPendienteAttribute()
    {
        return $this->precio - $this->total_pagado;
    }

    public function getPorcentajePagadoAttribute()
    {
        if ($this->precio <= 0) {
            return 0;
        }

        return round(($this->total_pagado / $this->precio) * 100);
    }

    /**
     * % de avance del proyecto para el cliente = tareas "Hecho" / total de
     * tareas del tablero (0-100). Usa la relacion tasks ya cargada.
     */
    public function getAvanceAttribute(): int
    {
        $total = $this->tasks->count();

        return $total > 0
            ? (int) round($this->tasks->where('columna', 'hecho')->count() / $total * 100)
            : 0;
    }

    /**
     * Precio del proyecto convertido a COP con la tasa estimada del proyecto.
     * Devuelve null si la moneda ya es COP o si no se cargó una tasa.
     */
    public function getPrecioCopEstimadoAttribute(): ?float
    {
        if ($this->moneda === 'COP' || empty($this->tasa_cambio_estimada)) {
            return null;
        }

        return round((float) $this->precio * (float) $this->tasa_cambio_estimada, 2);
    }

    public function getHorasConsumidasAttribute(): float
    {
        return (float) $this->bolsaMovimientos->sum('horas');
    }

    public function getHorasRestantesAttribute(): float
    {
        return (float) $this->horas_totales - $this->horas_consumidas;
    }

    public function getPorcentajeHorasAttribute(): int
    {
        if ((float) $this->horas_totales <= 0) {
            return 0;
        }

        return (int) min(round(($this->horas_consumidas / (float) $this->horas_totales) * 100), 100);
    }

    public function getEstadoLabelAttribute()
    {
        return match ($this->estado) {
            'cotizado' => 'Cotizado',
            'en_progreso' => 'En Progreso',
            'pausado' => 'Pausado',
            'completado' => 'Completado',
            'cancelado' => 'Cancelado',
            default => $this->estado,
        };
    }

    public function getEstadoColorAttribute()
    {
        return match ($this->estado) {
            'cotizado' => '#f7a831',
            'en_progreso' => '#007BFF',
            'pausado' => '#6c757d',
            'completado' => '#28a745',
            'cancelado' => '#dc3545',
            default => '#6c757d',
        };
    }

    public function scopeEstado($query, $estado)
    {
        return $query->where('estado', $estado);
    }

    public function scopeFuente($query, $fuente)
    {
        return $query->where('fuente', $fuente);
    }
}
