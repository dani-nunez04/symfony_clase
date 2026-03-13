<?php
declare(strict_types=1);

namespace App\Model;

class Vuelo extends Transporte
{
    private const INCREMENTO = 0.10;

    public function calcularPrecioFinal(): float
    {
        return round($this->getPrecioBase() * (1 + self::INCREMENTO), 2);
    }
}
