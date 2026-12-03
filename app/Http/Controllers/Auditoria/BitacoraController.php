<?php

namespace App\Http\Controllers\Auditoria;

use App\Http\Controllers\Controller;
use App\Models\Bitacora;
use App\Models\Entidad;
use App\Models\User;
use Illuminate\Http\Request;

class BitacoraController extends Controller
{
    public function index(Request $request)
    {
        /** @var User $usuario */
        $usuario = $request->user();

        abort_unless($usuario->esSuperAdmin() || $usuario->esAuditorInterno(), 403);

        $consulta = Bitacora::query()->with(['usuario', 'entidad']);
        if (! $usuario->esSuperAdmin()) {
            $consulta->where('entidad_id', $usuario->entidad_id);
        } elseif ($request->filled('entidad_id')) {
            $consulta->where('entidad_id', $request->integer('entidad_id'));
        }

        if ($request->filled('usuario_id') && ctype_digit((string) $request->input('usuario_id'))) {
            $consulta->where('usuario_id', $request->integer('usuario_id'));
        }

        if ($request->filled('modulo')) {
            $consulta->where('modulo', $request->string('modulo')->toString());
        }

        if ($request->filled('accion')) {
            $consulta->where('accion', $request->string('accion')->toString());
        }

        foreach (['desde' => '>=', 'hasta' => '<='] as $campo => $operador) {
            $fecha = $request->input($campo);
            if (is_string($fecha) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha) === 1) {
                $consulta->whereDate('created_at', $operador, $fecha);
            }
        }

        if ($request->filled('valor')) {
            $valor = trim((string) $request->input('valor'));
            $consulta->where(function ($query) use ($valor) {
                $query->where('ruta', 'like', "%{$valor}%")
                    ->orWhere('url', 'like', "%{$valor}%")
                    ->orWhere('ip', 'like', "%{$valor}%")
                    ->orWhereHas('usuario', fn ($usuarios) => $usuarios
                        ->where('nombres', 'like', "%{$valor}%")
                        ->orWhere('apellidos', 'like', "%{$valor}%")
                        ->orWhere('email', 'like', "%{$valor}%"));
            });
        }

        $eventos = $consulta->orderByDesc('created_at')->orderByDesc('id')->paginate(25)->withQueryString();
        $usuarios = User::query()
            ->when(! $usuario->esSuperAdmin(), fn ($query) => $query->where('entidad_id', $usuario->entidad_id))
            ->orderBy('apellidos')
            ->get();
        $modulos = (clone $consulta)->reorder()->distinct()->orderBy('modulo')->pluck('modulo');
        $entidades = $usuario->esSuperAdmin() ? Entidad::orderBy('razon_social')->get() : collect();

        return view('auditoria.bitacora.index', compact('eventos', 'usuarios', 'modulos', 'entidades'));
    }
}
