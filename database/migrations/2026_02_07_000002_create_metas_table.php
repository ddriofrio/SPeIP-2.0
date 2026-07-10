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
            // Un OEI puede tener varias metas.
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
