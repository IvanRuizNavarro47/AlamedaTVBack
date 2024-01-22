<?php

namespace App\DTOs;

use App\Entity\Canal;

class VideoDTO
{
    private ?int $id = null;
    private ?string $titulo = null;
    private ?string $url = null;
    private ?\DateTimeInterface $fecha_publicacion = null;
    private ?string $descripcion = null;
    private ?Canal $canal = null;

}
