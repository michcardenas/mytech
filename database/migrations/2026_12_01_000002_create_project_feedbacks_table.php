<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Detalles / feedback del cliente para la fase de entrega:
 * la "última milla" entre el 100% de desarrollo y el "Entregado".
 * El cliente reporta ajustes desde su portal y MyTech los resuelve.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_feedbacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('internal_project_id')->constrained()->cascadeOnDelete();
            $table->text('texto');
            $table->string('autor')->default('cliente');   // cliente | mytech
            $table->string('estado')->default('pendiente'); // pendiente | en_revision | resuelto
            $table->timestamp('resuelto_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_feedbacks');
    }
};
