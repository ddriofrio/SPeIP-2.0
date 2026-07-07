<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('oeis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opnd_id')->constrained('opnds')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users');
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->boolean('estado')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('oeis');
    }
};
