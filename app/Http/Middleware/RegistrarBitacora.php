<?php

namespace App\Http\Middleware;

use App\Services\Auditoria\BitacoraService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RegistrarBitacora
{
    public function __construct(private readonly BitacoraService $bitacora) {}

    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->user();
        $ruta = $request->route()?->getName();
        $response = $next($request);

        if ($usuario && $ruta && ! str_starts_with($ruta, 'auditoria.bitacora.') && $response->getStatusCode() < 500) {
            $this->bitacora->registrar($usuario, $request, $response->getStatusCode());
        }

        return $response;
    }
}
