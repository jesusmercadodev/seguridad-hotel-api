<?php

namespace App\Patterns\Proxy;

use App\Models\DTOs\VisitanteExterno;

interface VerificacionInterface
{
    public function consultarAntecedentes(string $dniExterno, string $rolEmpleadoInterno): VisitanteExterno;
}