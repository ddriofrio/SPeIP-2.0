<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('indicadores', function (Blueprint $table) {
            $table->id();
            // Relación 1 a 1: cada meta se mide con un único indicador.
            $table->foreignId('meta_id')->unique()->constrained('metas')->onDelete('cascade');
            $table->string('nombre_indicador');
            $table->text('descripcion')->nullable();
            $table->string('tipo_indicador');
            $table->string('unidad_medida');
            $table->boolean('estado')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('indicadores');
    }
};
