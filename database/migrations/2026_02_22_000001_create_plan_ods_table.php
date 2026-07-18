<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Relación muchos a muchos: un Plan Institucional puede contribuir
        // a varios ODS, y un ODS puede recibir el aporte de varios planes.
        Schema::create('plan_ods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_id')->constrained('planes_institucionales')->onDelete('cascade');
            $table->foreignId('ods_id')->constrained('ods_entidad')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['plan_id', 'ods_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_ods');
    }
};
