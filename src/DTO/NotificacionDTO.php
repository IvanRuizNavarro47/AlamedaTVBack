<?php

namespace App\DTO;

use App\Entity\TipoNotificacion;
use App\Entity\Usuario;

class NotificacionDTO
{
    private ?int $id = null;
    private ?string $descripcion = null;
    private ?TipoNotificacion $tipo = null;
    private ?bool $visto = null;
    private ?\DateTimeInterface $fecha = null;
    private ?Usuario $usuario = null;
}
