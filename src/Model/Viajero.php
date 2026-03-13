<?php
declare(strict_types=1);

namespace App\Model;

use App\Model\Trait\ProgramaPuntosTrait;

class Viajero
{
    use ProgramaPuntosTrait;

    private string $nombre;

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }
}
