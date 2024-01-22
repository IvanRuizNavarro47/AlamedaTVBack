<?php

namespace App\DTOs;

use App\Entity\Usuario;
use App\Entity\Video;

class ComentarioDTO
{
    private ?int $id = null;
    private ?string $contenido = null;
    private ?\DateTimeInterface $fecha_publicacion = null;
    private ?Video $video = null;
    private ?Usuario $usuario = null;

}
