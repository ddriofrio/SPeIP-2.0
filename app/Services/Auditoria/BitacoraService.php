<?php

namespace App\Services\Auditoria;

use App\Models\Bitacora;
use App\Models\User;
use Illuminate\Http\Request;

class BitacoraService
{
    public function registrar(User $usuario, Request $request, int $codigoRespuesta, ?string $accion = null): void
    {
        $nombreRuta = $request->route()?->getName();
        $segmentos = explode('.', (string) $nombreRuta);
        $modulo = match ($segmentos[0] ?? '') {
            'planificacion' => $segmentos[1] ?? 'planificacion',
            'superadmin', 'admin' => $segmentos[0],
            default => 'sistema',
        };

        Bitacora::create([
            'usuario_id' => $usuario->id,
            'entidad_id' => $usuario->entidad_id,
            'modulo' => $accion === null ? $modulo : 'autenticacion',
            'accion' => $accion ?? $this->accionPorMetodo($request),
            'metodo_http' => strtoupper($request->method()),
            'ruta' => $nombreRuta,
            'url' => '/'.ltrim($request->path(), '/'),
            'codigo_respuesta' => $codigoRespuesta,
            'ip' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 1000),
        ]);
    }

    private function accionPorMetodo(Request $request): string
    {
        return match (strtoupper($request->method())) {
            'POST' => 'crear o enviar',
            'PUT', 'PATCH' => 'actualizar',
            'DELETE' => 'eliminar',
            default => 'consultar',
        };
    }
}
