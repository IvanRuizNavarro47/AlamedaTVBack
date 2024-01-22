<?php

namespace App\DTOs;

use App\Entity\Usuario;
use App\Entity\Video;

class NoMeGustaDTO
{
    private ?int $id = null;
    private ?bool $no_me_gusta = null;
    private ?Video $id_video = null;
    private ?Usuario $id_usuario = null;
}
