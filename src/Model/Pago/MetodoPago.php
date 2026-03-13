<?php
declare(strict_types=1);

namespace App\Model\Pago;

use App\Model\Exception\PagoFallidoException;

interface MetodoPago
{
    /**
     * @throws PagoFallidoException
     */
    public function pagar(float $importe): string;
}
