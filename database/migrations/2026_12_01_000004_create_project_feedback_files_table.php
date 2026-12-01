<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Archivos de evidencia (imágenes, PDF, video) adjuntos a un detalle de entrega. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_feedback_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_feedback_id')->constrained()->cascadeOnDelete();
            $table->string('nombre');
            $table->string('archivo');
            $table->string('tipo')->nullable();   // mime
            $table->unsignedBigInteger('tamano')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_feedback_files');
    }
};
