<?php
declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;

abstract class Transporte
{
    private string $origen;
    private string $destino;
    private DateTimeImmutable $fechaSalida;
    private DateTimeImmutable $fechaLlegada;
    private float $precioBase;

    public function __construct(
        string $origen,
        string $destino,
        DateTimeImmutable $fechaSalida,
        DateTimeImmutable $fechaLlegada,
        float $precioBase
    ) {
        $this->origen = $origen;
        $this->destino = $destino;
        $this->fechaSalida = $fechaSalida;
        $this->fechaLlegada = $fechaLlegada;
        $this->precioBase = $precioBase;
    }

    public function getOrigen(): string
    {
        return $this->origen;
    }

    public function getDestino(): string
    {
        return $this->destino;
    }

    public function getFechaSalida(): DateTimeImmutable
    {
        return $this->fechaSalida;
    }

    public function getFechaLlegada(): DateTimeImmutable
    {
        return $this->fechaLlegada;
    }

    public function getPrecioBase(): float
    {
        return $this->precioBase;
    }

    abstract public function calcularPrecioFinal(): float;
}
