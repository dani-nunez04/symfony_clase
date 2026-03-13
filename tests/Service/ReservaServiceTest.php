<?php
declare(strict_types=1);

namespace Tests\Service;

use App\Model\Reserva;
use App\Model\Vuelo;
use App\Model\Viajero;
use App\Model\Pago\PagoTarjeta;
use App\Service\ReservaService;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

class ReservaServiceTest extends TestCase
{
    public function testCrearReservaCompletaCorrectamente(): void
    {
        $reservaService = new ReservaService();

        $viajero = new Viajero('Ana');
        $viajero->acumularPuntos(200); // 2 bloques => 10% de descuento

        $transporte = new Vuelo(
            'Vigo',
            'Madrid',
            new DateTimeImmutable('2026-03-20 10:00:00'),
            new DateTimeImmutable('2026-03-20 11:15:00'),
            100.00
        );

        $metodoPago = new PagoTarjeta();

        $reserva = $reservaService->crearReserva($transporte, $viajero, $metodoPago);

        $this->assertInstanceOf(Reserva::class, $reserva);
        $this->assertSame($transporte, $reserva->getTransporte());
        $this->assertSame($viajero, $reserva->getViajero());

        // Vuelo: 100 + 10% = 110
        // Descuento viajero: 10% de 110 = 11
        // Precio final: 99
        $this->assertEqualsWithDelta(99.00, $reserva->getPrecioFinalPagado(), 0.0001);

        // Puntos iniciales: 200
        // Puntos ganados: floor(99 / 10) = 9
        $this->assertSame(209, $viajero->getPuntos());

        $this->assertSame('Pago de 99 realizado con tarjeta.', $reserva->getDetallePago());
    }
}
