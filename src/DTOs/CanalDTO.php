<?php

namespace App\DTOs;

use App\Entity\Usuario;

class CanalDTO
{
    private ?int $id = null;
    private ?string $descripcion = null;
    private ?\DateTimeInterface $fecha_creacion = null;
    private ?string $url_imagen = null;
    private ?Usuario $usuario = null;
}
