<?php

namespace App\DTOs;

use App\Entity\Usuario;
use App\Entity\Video;

class VisualizacionDTO
{
    private ?int $id = null;
    private ?Video $video = null;
    private ?Usuario $usuario = null;
}
