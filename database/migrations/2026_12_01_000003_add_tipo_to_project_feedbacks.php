<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Tipo de detalle para que el cliente indique qué clase de ajuste reporta. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_feedbacks', function (Blueprint $table) {
            if (! Schema::hasColumn('project_feedbacks', 'tipo')) {
                $table->string('tipo')->default('falta')->after('autor'); // falta | error | cambio | duda
            }
        });
    }

    public function down(): void
    {
        Schema::table('project_feedbacks', function (Blueprint $table) {
            if (Schema::hasColumn('project_feedbacks', 'tipo')) {
                $table->dropColumn('tipo');
            }
        });
    }
};
