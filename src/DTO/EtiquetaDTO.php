<?php

namespace App\DTO;

class EtiquetaDTO
{
    private ?int $id = null;
    private ?string $nombre = null;

    public function __construct(int $id, string $nombre)
    {
        $this->id = $id;
        $this->nombre = $nombre;
    }

    // Getters para id y nombre

    public function getId(): int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }
}
