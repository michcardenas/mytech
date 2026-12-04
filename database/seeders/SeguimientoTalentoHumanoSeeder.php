<?php

namespace Database\Seeders;

use App\Models\InternalProject;
use App\Models\ProjectArea;
use Illuminate\Database\Seeder;

/**
 * Carga la vista de seguimiento del cliente para el proyecto
 * "Sistema Integral de Gestión del Talento Humano y Desempeño"
 * (cliente Don Juan Carlos, +57 310 233 4308 — Ref. ERS-RH-001).
 *
 * Deja los 11 módulos del alcance como áreas del tablero, cada uno con su
 * "qué incluye" (descripción) y un ítem entregado, para que el portal del
 * cliente muestre el avance por módulos tal como en el proyecto de ejemplo.
 * Además fija el alcance/condiciones y activa el seguimiento al cliente.
 *
 * Idempotente: se puede correr varias veces sin duplicar.
 *
 *   php artisan db:seed --class=SeguimientoTalentoHumanoSeeder --force
 */
class SeguimientoTalentoHumanoSeeder extends Seeder
{
    public function run(): void
    {
        $project = InternalProject::query()
            ->where('nombre', 'Sistema Integral de Gestión del Talento Humano y Desempeño')
            ->where('cliente_contacto', 'like', '%3102334308%')
            ->first();

        if (! $project) {
            $this->command->warn('No se encontró el proyecto de Talento Humano de Juan Carlos (+57 310 233 4308). Nada que hacer.');

            return;
        }

        // 11 módulos del alcance (Ref. ERS-RH-001 v1.0): nombre + "qué incluye".
        $modulos = [
            ['01 · Seguridad, usuarios y perfiles', 'Autenticación, gestión de sesiones y contraseñas, RBAC por ámbito (Usuario + Rol + Área + Funcionalidad + Acción), gestión de usuarios y su asociación con colaboradores y áreas.'],
            ['02 · Configuración maestra', 'CRUD de áreas, colaboradores, perfiles de cargo y catálogo de competencias (blandas y técnicas) con nivel esperado.'],
            ['03 · Gestión de colaboradores', 'Ficha del colaborador relacionada con área, cargo, perfil, jefe inmediato, estados e historial.'],
            ['04 · Evaluación de desempeño', 'Evaluaciones por período, escala configurable (1–5), carga automática de competencias del perfil, variables objetivas, motor de cálculo ponderado, evaluación de jefes y control de períodos y estados.'],
            ['05 · Gestión disciplinaria', 'Llamados de atención, descargos y respuesta, sanciones; flujo completo con estados, fechas, responsables y trazabilidad.'],
            ['06 · Gestión de permisos', 'Solicitud y consulta, motor de aprobaciones parametrizable por niveles y alimentación automática del ausentismo.'],
            ['07 · Consultas y reportes', 'Reportes de desempeño, permisos y disciplina con filtros combinados y exportación a Excel y PDF según rol.'],
            ['08 · Dashboard gerencial', 'Capa analítica con indicadores de organización, desempeño, disciplina, ausentismo y gestión; índice consolidado de desempeño y apoyo a bonificaciones.'],
            ['09 · Notificaciones', 'Motor centralizado de alertas (solicitudes, aprobaciones, evaluaciones, disciplinarios, permisos) con destinatarios y reglas configurables.'],
            ['10 · Integración / acceso a Autogestión', 'Acceso al aplicativo externo Autogestión desde la plataforma, según los accesos disponibles.'],
            ['11 · Auditoría y trazabilidad', 'Bitácora de operaciones críticas (fecha/hora, usuario, módulo, acción, registro) transversal a todos los módulos.'],
        ];

        $orden = 1;
        foreach ($modulos as [$nombre, $desc]) {
            $color = ProjectArea::PALETA[($orden - 1) % count(ProjectArea::PALETA)];

            $area = ProjectArea::updateOrCreate(
                ['internal_project_id' => $project->id, 'nombre' => $nombre],
                ['descripcion' => $desc, 'color' => $color, 'orden' => $orden]
            );

            // Un ítem entregado por módulo (desarrollo al 100%). Solo si el módulo
            // aún no tiene ítems, para no duplicar al re-correr el seeder.
            if ($area->tasks()->count() === 0) {
                $project->tasks()->create([
                    'area_id' => $area->id,
                    'titulo' => 'Desarrollo entregado y verificado',
                    'columna' => 'hecho',
                    'prioridad' => 'media',
                    'orden' => 1,
                ]);
            }

            $orden++;
        }

        // Quita las tareas "fase" sueltas (sin módulo) para que el avance y el
        // tablero queden organizados por los 11 módulos del contrato.
        $project->tasks()->whereNull('area_id')->delete();

        // Alcance y condiciones que ve el cliente en su portal.
        $project->puntos_acuerdo = [
            'Parametrización real: escalas, ponderaciones, períodos, tipos de permiso, niveles de aprobación y reglas se configuran sin tocar código.',
            'Seguridad por diseño: control de acceso RBAC por ámbito en la arquitectura, no solo en la interfaz.',
            'Entrega del código fuente y la documentación: 100% del cliente, en su repositorio.',
            'Garantía de 30 días de corrección de defectos sin costo desde la entrega final (no cubre cambios de alcance ni fallas de terceros).',
            'La integración/acceso a Autogestión (Módulo 10) está sujeta a la disponibilidad de sus accesos o API.',
            'El cliente designa una contraparte funcional por área y participa en las pruebas de aceptación (UAT).',
        ];
        $project->mostrar_seguimiento_cliente = true;
        $project->save();

        $avance = $project->fresh()->avance;
        $this->command->info("Seguimiento Talento Humano (proyecto #{$project->id}) listo: 11 módulos del alcance, avance {$avance}%.");
    }
}
