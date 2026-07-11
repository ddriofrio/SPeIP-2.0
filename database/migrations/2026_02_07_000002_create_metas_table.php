<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('metas', function (Blueprint $table) {
            $table->id();
            // Un Proyecto puede tener varias metas (física, financiera, etc.).
            $table->foreignId('proyecto_id')->constrained('proyectos')->onDelete('cascade');
            // Derivado automáticamente del proyecto->oei_id al crear la meta,
            // se guarda aparte para no tener que recorrer proyecto->oei en cada consulta.
            $table->foreignId('oei_id')->constrained('oeis')->onDelete('cascade');
            $table->string('nombre_meta');
            $table->text('descripcion')->nullable();
            $table->decimal('linea_base', 15, 2)->default(0);
            $table->decimal('valor_actual', 15, 2)->default(0);
            $table->decimal('valor_esperado', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metas');
    }
};
