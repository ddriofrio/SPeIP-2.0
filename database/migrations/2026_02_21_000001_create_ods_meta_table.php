<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Un ODS puede alinearse con varias metas oficiales de la Agenda
        // 2030 (ej. ODS 1 con las metas 1.1, 1.2, 1.4), así que en vez de
        // un par de campos sueltos en ods_entidad, cada ODS tiene una
        // relación 1 a muchos con sus metas seleccionadas.
        Schema::create('ods_meta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ods_id')->constrained('ods_entidad')->onDelete('cascade');
            $table->string('codigo', 10);
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ods_meta');
    }
};
