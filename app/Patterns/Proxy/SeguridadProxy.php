<?php

namespace App\Patterns\Proxy;

use App\Models\DTOs\VisitanteExterno;

class SeguridadProxy implements VerificacionInterface
{
    private ServicioVerificacionReal $servicioReal;

    public function __construct()
    {
        $this->servicioReal = new ServicioVerificacionReal();
    }

    public function consultarAntecedentes(string $dniExterno, string $rolEmpleadoInterno): VisitanteExterno
    {
        $visitante = $this->servicioReal->consultarAntecedentes($dniExterno, $rolEmpleadoInterno);

        // Regla del Proxy: Ocultar detalles sensibles al guarda
        if (strtoupper($rolEmpleadoInterno) === 'GUARDA' && $visitante->esNoGrato) {
            $visitante->motivoAntecedente = 'CONFIDENCIAL - Alerta de seguridad. Llame al Supervisor de Turno inmediatamente.';
        }

        return $visitante;
    }
}
