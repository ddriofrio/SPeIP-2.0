<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $rolAntiguo = DB::table('roles')->where('nombre_rol', 'auditor')->first();

        if (! $rolAntiguo) {
            return;
        }

        $rolInterno = DB::table('roles')->where('nombre_rol', 'auditor_interno')->first();

        if (! $rolInterno) {
            $ahora = now();
            $rolInternoId = DB::table('roles')->insertGetId([
                'nombre_rol' => 'auditor_interno',
                'descripcion' => 'Consulta la trazabilidad y gestiona informes de auditoría de su entidad.',
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ]);
        } else {
            $rolInternoId = $rolInterno->id;
        }

        DB::table('users')
            ->where('rol_id', $rolAntiguo->id)
            ->update(['rol_id' => $rolInternoId]);

        DB::table('roles')->where('id', $rolAntiguo->id)->delete();
    }

    public function down(): void
    {
        // No es reversible: las cuentas del rol anterior se consolidan en auditor_interno.
    }
};
