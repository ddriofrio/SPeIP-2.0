<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proyectos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('oei_id')->constrained('oeis')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users');
            $table->string('cup')->unique();
            $table->string('nombre');
            $table->text('descripcion');
            $table->enum('tipo_proyecto', ['PIP', 'PDS', 'PMI', 'APP']);
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->decimal('monto_total', 12, 2);
            $table->boolean('estado')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proyectos');
    }
};
