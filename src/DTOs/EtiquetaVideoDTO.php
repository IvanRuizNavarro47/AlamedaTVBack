<?php

namespace App\DTOs;

use App\Entity\Etiqueta;
use App\Entity\Video;

class EtiquetaVideoDTO
{
   private ?int $id = null;
   private ?Etiqueta $etiqueta = null;
   private ?Video $video = null;
}
