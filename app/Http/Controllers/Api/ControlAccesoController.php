<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Patterns\Proxy\SeguridadProxy;
use App\Patterns\Singleton\LoggerSingleton;
use App\Events\VisitanteNoGratoDetectado;

class ControlAccesoController extends Controller
{
    public function verificarAcceso(Request $request, string $dniExterno)
    {
        $rolEmpleado = $request->header('X-Rol-Empleado');

        if (!$rolEmpleado) {
            return response()->json(['error' => "Falta el encabezado 'X-Rol-Empleado' (Guarda/Supervisor)."], 400);
        }

        // 1. PROXY: Consultar datos protegiendo la información
        $proxy = new SeguridadProxy();
        $visitante = $proxy->consultarAntecedentes($dniExterno, $rolEmpleado);

        // 2. SINGLETON: Registrar el intento en el log
        LoggerSingleton::getInstance()->registrarIntento($dniExterno, $rolEmpleado, !$visitante->esNoGrato);

        // 3. OBSERVER: Si es No Grato, disparamos el evento (que activará el Listener del Email)
        if ($visitante->esNoGrato) {
            VisitanteNoGratoDetectado::dispatch($dniExterno);

            return response()->json([
                'alerta' => 'ACCESO DENEGADO',
                'datosExterno' => $visitante
            ], 403);
        }

        return response()->json([
            'alerta' => 'ACCESO PERMITIDO',
            'datosExterno' => $visitante
        ], 200);
    }
}
