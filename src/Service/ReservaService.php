<?php
declare(strict_types=1);

namespace App\Service;

use App\Model\Exception\PagoFallidoException;
use App\Model\Pago\MetodoPago;
use App\Model\Reserva;
use App\Model\Transporte;
use App\Model\Viajero;

class ReservaService
{
    /**
     * Crea una reserva de transporte para un viajero usando el método de pago indicado.
     *
     * El proceso calcula primero el precio final del transporte, luego obtiene el
     * descuento que corresponde al viajero según sus puntos acumulados, procesa el
     * pago del importe resultante, suma los nuevos puntos generados por esa compra
     * y finalmente devuelve la reserva creada.
     *
     * @param Transporte $transporte Transporte seleccionado para la reserva.
     * @param Viajero $viajero Viajero que realiza la reserva.
     * @param MetodoPago $metodoPago Método de pago utilizado para abonar la reserva.
     *
     * @return Reserva La reserva creada con el transporte, el viajero y el precio final pagado.
     *
     * @throws PagoFallidoException Se lanza cuando el importe final no es válido para procesar el pago.
     */
    public function crearReserva(
        Transporte $transporte,
        Viajero $viajero,
        MetodoPago $metodoPago
    ): Reserva {
        $precioTransporte = $transporte->calcularPrecioFinal();
        $descuento = $viajero->calcularDescuento($precioTransporte);
        $precioFinalPagado = round($precioTransporte - $descuento, 2);

        $detallePago = $metodoPago->pagar($precioFinalPagado);

        $viajero->acumularPuntosPorImporte($precioFinalPagado);

        return new Reserva(
            $transporte,
            $viajero,
            $precioFinalPagado,
            $detallePago
        );
    }
}
