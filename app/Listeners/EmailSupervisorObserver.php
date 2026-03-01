<?php

namespace App\Listeners;

use App\Events\VisitanteNoGratoDetectado;
use Illuminate\Support\Facades\Log;

class EmailSupervisorObserver
{
    public function handle(VisitanteNoGratoDetectado $event): void
    {
        // Aquí usarías la clase Mail de Laravel: Mail::to('supervisor@hotel.com')->send(...)
        Log::alert("[📧 ALERTA AUTOMÁTICA AL SUPERVISOR] El visitante con DNI {$event->dniExterno} está intentando acceder a las instalaciones.");
    }
}
