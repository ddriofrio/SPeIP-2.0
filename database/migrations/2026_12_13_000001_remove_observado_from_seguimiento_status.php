<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('seguimientos_planificacion')
            ->where('estado_informe', 'observado')
            ->update(['estado_informe' => 'en_revision']);

        Schema::table('seguimientos_planificacion', function (Blueprint $table): void {
            $table->enum('estado_informe', ['sin_revisar', 'en_revision', 'aprobado'])
                ->default('sin_revisar')
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('seguimientos_planificacion', function (Blueprint $table): void {
            $table->enum('estado_informe', ['sin_revisar', 'en_revision', 'observado', 'aprobado'])
                ->default('sin_revisar')
                ->change();
        });
    }
};
