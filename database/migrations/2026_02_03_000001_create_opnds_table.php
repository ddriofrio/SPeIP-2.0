<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opnds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_id')->constrained('planes_institucionales')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users');
            $table->string('eje');
            $table->integer('numero')->nullable();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->boolean('estado')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opnds');
    }
};
