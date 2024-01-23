<?php

namespace App\DTOs;

use App\Entity\Rol;

class UsuarioDTO
{
    private ?int $id = null;
    private ?string $username = null;
    private ?string $password = null;
    private ?Rol $rol = null;
    private ?string $nombre = null;
    private ?string $apellidos = null;
    private ?\DateTimeInterface $fecha_nacimiento = null;
    private ?string $email = null;
}
