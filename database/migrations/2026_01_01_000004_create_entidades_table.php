<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entidades', function (Blueprint $table) {
            $table->id();
            $table->string('ruc', 13)->unique();
            $table->string('razon_social');
            $table->enum('tipo_entidad', [
                'Función Ejecutiva',
                'Función del Estado',
                'Empresas Públicas',
                'Entidades Financieras Públicas',
                'Instituciones de Seguridad Social',
                'GAD',
            ]);
            $table->string('correo_institucional');
            $table->boolean('estado')->default(true);
            $table->text('motivo_baja')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entidades');
    }
};
