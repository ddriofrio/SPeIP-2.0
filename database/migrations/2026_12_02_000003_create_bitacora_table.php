<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bitacora', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('entidad_id')->nullable()->constrained('entidades')->nullOnDelete();
            $table->string('modulo', 80);
            $table->string('accion', 120);
            $table->string('metodo_http', 10);
            $table->string('ruta', 190)->nullable();
            $table->text('url');
            $table->unsignedSmallInteger('codigo_respuesta');
            $table->string('ip', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->index(['entidad_id', 'created_at'], 'bit_entidad_fecha_idx');
            $table->index(['usuario_id', 'created_at'], 'bit_usuario_fecha_idx');
            $table->index(['modulo', 'accion'], 'bit_modulo_accion_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora');
    }
};
