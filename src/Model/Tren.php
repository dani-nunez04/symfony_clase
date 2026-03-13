<?php
declare(strict_types=1);

namespace App\Model;

class Tren extends Transporte
{
    private const DESCUENTO = 0.05;

    public function calcularPrecioFinal(): float
    {
        return round($this->getPrecioBase() * (1 - self::DESCUENTO), 2);
    }
}
