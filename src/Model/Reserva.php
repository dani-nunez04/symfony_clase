<?php
declare(strict_types=1);

namespace App\Model;

class Reserva
{
    private Transporte $transporte;
    private Viajero $viajero;
    private float $precioFinalPagado;
    private string $detallePago;

    public function __construct(
        Transporte $transporte,
        Viajero $viajero,
        float $precioFinalPagado,
        string $detallePago
    ) {
        $this->transporte = $transporte;
        $this->viajero = $viajero;
        $this->precioFinalPagado = $precioFinalPagado;
        $this->detallePago = $detallePago;
    }

    public function getTransporte(): Transporte
    {
        return $this->transporte;
    }

    public function getViajero(): Viajero
    {
        return $this->viajero;
    }

    public function getPrecioFinalPagado(): float
    {
        return $this->precioFinalPagado;
    }

    public function getDetallePago(): string
    {
        return $this->detallePago;
    }
}
