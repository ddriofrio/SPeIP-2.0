<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seguimientos_planificacion', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo_modulo', ['proyecto', 'meta', 'indicador']);
            $table->foreignId('proyecto_id')->constrained('proyectos')->cascadeOnDelete();
            $table->foreignId('meta_id')->nullable()->constrained('metas')->nullOnDelete();
            $table->foreignId('indicador_id')->nullable()->constrained('indicadores')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users');
            $table->decimal('avance_fisico', 5, 2);
            $table->enum('estado_informe', ['sin_revisar', 'en_revision', 'observado', 'aprobado'])
                ->default('sin_revisar');
            $table->date('fecha_seguimiento');
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['proyecto_id', 'tipo_modulo', 'fecha_seguimiento']);
            $table->index(['meta_id', 'fecha_seguimiento']);
            $table->index(['indicador_id', 'fecha_seguimiento']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seguimientos_planificacion');
    }
};
