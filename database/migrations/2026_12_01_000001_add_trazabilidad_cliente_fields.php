<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Trazabilidad del proyecto para el portal del cliente:
 * - descripcion del modulo (lo que incluye segun el contrato) en las areas.
 * - visible_cliente en los archivos (ej. el contrato se muestra al cliente).
 * - mostrar_seguimiento_cliente en el proyecto (activa la vista de avance por modulos).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_areas', function (Blueprint $table) {
            if (! Schema::hasColumn('project_areas', 'descripcion')) {
                $table->text('descripcion')->nullable()->after('nombre');
            }
        });

        Schema::table('project_files', function (Blueprint $table) {
            if (! Schema::hasColumn('project_files', 'visible_cliente')) {
                $table->boolean('visible_cliente')->default(false)->after('tamano');
            }
        });

        Schema::table('internal_projects', function (Blueprint $table) {
            if (! Schema::hasColumn('internal_projects', 'mostrar_seguimiento_cliente')) {
                $table->boolean('mostrar_seguimiento_cliente')->default(false)->after('puntos_acuerdo');
            }
        });
    }

    public function down(): void
    {
        Schema::table('project_areas', function (Blueprint $table) {
            if (Schema::hasColumn('project_areas', 'descripcion')) {
                $table->dropColumn('descripcion');
            }
        });

        Schema::table('project_files', function (Blueprint $table) {
            if (Schema::hasColumn('project_files', 'visible_cliente')) {
                $table->dropColumn('visible_cliente');
            }
        });

        Schema::table('internal_projects', function (Blueprint $table) {
            if (Schema::hasColumn('internal_projects', 'mostrar_seguimiento_cliente')) {
                $table->dropColumn('mostrar_seguimiento_cliente');
            }
        });
    }
};
