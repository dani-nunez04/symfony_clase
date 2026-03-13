<?php
declare(strict_types=1);

namespace App\Model\Pago;

use App\Model\Exception\PagoFallidoException;

class PagoTarjeta implements MetodoPago
{
    public function pagar(float $importe): string
    {
        if ($importe <= 0) {
            throw new PagoFallidoException('El importe debe ser mayor que 0.');
        }

        return "Pago de {$importe} realizado con tarjeta.";
    }
}
