<?php

namespace App\Patterns\Proxy;

use App\Models\DTOs\VisitanteExterno;

class ServicioVerificacionReal implements VerificacionInterface
{
    public function consultarAntecedentes(string $dniExterno, string $rolEmpleadoInterno): VisitanteExterno
    {
        // Simulación de búsqueda en base de datos
        if ($dniExterno === '123456') {
            return new VisitanteExterno(
                dni: $dniExterno,
                nombreCompleto: 'Carlos Contratista',
                tipoVisitante: 'Contratista de Mantenimiento',
                esNoGrato: true,
                motivoAntecedente: 'Sustracción de material en el piso 4 el 15/10/2025.'
            );
        }

        return new VisitanteExterno($dniExterno, 'Visitante Regular', 'Cliente', false, 'Sin antecedentes');
    }
}
