<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ods_agendas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150)->unique();
            $table->unsignedSmallInteger('anio_inicio');
            $table->unsignedSmallInteger('anio_fin');
            $table->text('descripcion')->nullable();
            $table->boolean('estado')->default(true);
            $table->timestamps();
        });

        Schema::create('ods_catalogo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agenda_id')->constrained('ods_agendas')->restrictOnDelete();
            $table->unsignedTinyInteger('numero');
            $table->string('nombre', 255);
            $table->text('descripcion')->nullable();
            $table->boolean('estado')->default(true);
            $table->timestamps();
            $table->unique(['agenda_id', 'numero']);
        });

        Schema::create('ods_metas_catalogo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ods_catalogo_id')->constrained('ods_catalogo')->restrictOnDelete();
            $table->string('codigo', 10);
            $table->text('descripcion');
            $table->boolean('estado')->default(true);
            $table->timestamps();
            $table->unique(['ods_catalogo_id', 'codigo']);
        });

        Schema::table('ods_entidad', function (Blueprint $table) {
            $table->foreignId('ods_catalogo_id')
                ->nullable()
                ->after('user_id')
                ->constrained('ods_catalogo')
                ->nullOnDelete();
        });

        Schema::table('ods_meta', function (Blueprint $table) {
            $table->foreignId('meta_catalogo_id')
                ->nullable()
                ->after('ods_id')
                ->constrained('ods_metas_catalogo')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ods_meta', function (Blueprint $table) {
            $table->dropConstrainedForeignId('meta_catalogo_id');
        });

        Schema::table('ods_entidad', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ods_catalogo_id');
        });

        Schema::dropIfExists('ods_metas_catalogo');
        Schema::dropIfExists('ods_catalogo');
        Schema::dropIfExists('ods_agendas');
    }
};
