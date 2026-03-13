<?php
declare(strict_types=1);

namespace App\Model\Trait;

trait ProgramaPuntosTrait
{
    private int $puntos = 0;

    private const EUROS_POR_PUNTO = 10;
    private const PUNTOS_POR_BLOQUE = 100;
    private const DESCUENTO_POR_BLOQUE = 0.05;

    public function acumularPuntos(int $puntos): void
    {
        if ($puntos > 0) {
            $this->puntos += $puntos;
        }
    }

    public function getPuntos(): int
    {
        return $this->puntos;
    }

    public function calcularDescuento(float $importe): float
    {
        $bloquesCompletos = intdiv($this->puntos, self::PUNTOS_POR_BLOQUE);
        $porcentajeTotalDescuento = $bloquesCompletos * self::DESCUENTO_POR_BLOQUE;

        return round($importe * $porcentajeTotalDescuento, 2);
    }

    public function acumularPuntosPorImporte(float $importe): void
    {
        if ($importe <= 0) {
            return;
        }

        $puntosGanados = (int) floor($importe / self::EUROS_POR_PUNTO);
        $this->acumularPuntos($puntosGanados);
    }
}
