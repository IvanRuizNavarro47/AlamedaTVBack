<?php

namespace App\DTOs;

use App\Entity\Usuario;
use App\Entity\Video;

class MeGustaDTO
{
    private ?int $id = null;
    private ?bool $me_gusta = null;
    private ?Video $id_video = null;
    private ?Usuario $id_usuario = null;
}
