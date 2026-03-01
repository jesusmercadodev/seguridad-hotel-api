<?php

namespace App\Patterns\Singleton;

use Illuminate\Support\Facades\Log;

class LoggerSingleton
{
    private static ?LoggerSingleton $instance = null;

    private function __construct() {}

    // Evitar clonación
    protected function __clone() {}

    public static function getInstance(): LoggerSingleton
    {
        if (self::$instance === null) {
            self::$instance = new LoggerSingleton();
        }
        return self::$instance;
    }

    public function registrarIntento(string $dniExterno, string $rolEmpleado, bool $accesoPermitido): void
    {
        $estado = $accesoPermitido ? 'PERMITIDO' : 'BLOQUEADO';
        $mensaje = "[LOG SEGURIDAD] Operador: {$rolEmpleado} | DNI Consultado: {$dniExterno} | Resultado: {$estado}";
        
        // Escribe en storage/logs/laravel.log
        Log::info($mensaje); 
    }
}