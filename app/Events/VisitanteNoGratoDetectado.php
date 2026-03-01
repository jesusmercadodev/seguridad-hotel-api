<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class VisitanteNoGratoDetectado
{
    use Dispatchable, SerializesModels;

    public string $dniExterno;

    public function __construct(string $dniExterno)
    {
        $this->dniExterno = $dniExterno;
    }
}
