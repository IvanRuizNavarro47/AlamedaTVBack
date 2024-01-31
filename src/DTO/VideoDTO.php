<?php

namespace App\DTO;

use App\Entity\Canal;
use DateTimeInterface;

class VideoDTO
{
    private ?int $id = null;
    private ?string $titulo = null;
    private ?string $url = null;
    private ?\DateTimeInterface $fecha_publicacion = null;
    private ?string $descripcion = null;
    private ?int $canal = null;

    public function __construct(
        string $titulo,
        string $url,
        string $descripcion,
        int $canal,
        ?int $id = null,
        ?DateTimeInterface $fecha_publicacion = null
    ) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->url = $url;
        $this->fecha_publicacion = $fecha_publicacion ?: new \DateTime();
        $this->descripcion = $descripcion;
        $this->canal = $canal;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function getFechaPublicacion(): DateTimeInterface
    {
        return $this->fecha_publicacion;
    }

    public function getFechaPublicacionFormatted(): ?string
    {
        return $this->fecha_publicacion ? $this->fecha_publicacion->format('Y-m-d H:i:s.u') : null;
    }

    public function getDescripcion(): string
    {
        return $this->descripcion;
    }

    public function getCanal(): int
    {
        return $this->canal;
    }
}
