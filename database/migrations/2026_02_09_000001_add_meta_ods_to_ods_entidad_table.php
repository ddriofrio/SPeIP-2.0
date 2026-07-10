<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ods_entidad', function (Blueprint $table) {
            // Meta oficial de la Agenda 2030 elegida dentro del ODS (ej. "1.1").
            $table->string('meta_codigo', 10)->nullable()->after('numero');
            $table->text('meta_descripcion')->nullable()->after('meta_codigo');
        });
    }

    public function down(): void
    {
        Schema::table('ods_entidad', function (Blueprint $table) {
            $table->dropColumn(['meta_codigo', 'meta_descripcion']);
        });
    }
};
