<?php

namespace App\DTOs;

use App\Entity\Canal;
use App\Entity\Usuario;

class SubscripcionDTO
{
    private ?int $id = null;
    private ?Canal $canal = null;
    private ?Usuario $subscriptor = null;
}
