<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('cedula', 10)->unique();
            $table->string('nombres');
            $table->string('apellidos');
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('telefono', 20)->nullable();
            $table->string('cargo')->nullable();
            $table->string('password');
            $table->boolean('estado')->default(true);
            $table->boolean('must_change_password')->default(true);
            $table->text('motivo_baja')->nullable();
            $table->foreignId('rol_id')->constrained('roles')->restrictOnDelete();
            $table->foreignId('entidad_id')->nullable()->constrained('entidades')->nullOnDelete();
            $table->rememberToken();
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
