<?php

namespace App\Entity;

use App\Repository\TokenAccesoRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TokenAccesoRepository::class)]
#[ORM\Table(name: "token_acceso", schema: "alamedatv")]
class TokenAcceso
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 800)]
    private ?string $token = null;

    #[ORM\Column(type: "datetime")]
    private ?\DateTimeInterface $fecha_expiracion = null;

    #[ORM\ManyToOne(inversedBy: 'tokenAccesos')]
    #[ORM\JoinColumn(name: "id_usuario", nullable: false)]
    private ?Usuario $id_usuario = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function setToken(string $token): static
    {
        $this->token = $token;

        return $this;
    }

    public function setFechaExpiracion(string $fecha_expiracion): static
    {
        $dateTime = \DateTime::createFromFormat('d/m/Y', $fecha_expiracion);

        if ($dateTime === false) {
            throw new \InvalidArgumentException('Fecha de creación no válida: ' . $fecha_expiracion);
        }

        $this->fecha_expiracion = $dateTime;

        return $this;
    }

    public function getFechaExpiracion(): ?string
    {
        return $this->fecha_expiracion?->format('d/m/Y');
    }

    public function getIdUsuario(): ?Usuario
    {
        return $this->id_usuario;
    }

    public function setIdUsuario(?Usuario $id_usuario): static
    {
        $this->id_usuario = $id_usuario;

        return $this;
    }
}
