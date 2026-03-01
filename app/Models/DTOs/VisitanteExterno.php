<?php

namespace App\Models\DTOs;

class VisitanteExterno
{
    public function __construct(
        public string $dni,
        public string $nombreCompleto,
        public string $tipoVisitante,
        public bool $esNoGrato,
        public string $motivoAntecedente = ''
    ) {}
}