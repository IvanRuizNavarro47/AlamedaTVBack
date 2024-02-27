<?php

namespace App\Entity;

use App\Repository\NotificacionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: NotificacionRepository::class)]
#[ORM\Table(name: "notificacion", schema: "alamedatv")]
class Notificacion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $descripcion = null;

    #[ORM\Column]
    private ?bool $visto = null;

    #[ORM\Column(type: "datetime")]
    private ?\DateTimeInterface $fecha = null;

    #[ORM\ManyToOne(targetEntity: Usuario::class)]
    #[ORM\JoinColumn(name: "id_usuario", nullable: false)]
    private ?Usuario $usuario = null;

    #[ORM\ManyToOne(inversedBy: 'notificaciones')]
    #[ORM\JoinColumn(name: "id_tipo", nullable: false)]
    private ?TipoNotificacion $tipo = null;

    public function getTipo(): ?TipoNotificacion
    {
        return $this->tipo;
    }

    public function setTipo(TipoNotificacion $tipo): static
    {
        $this->tipo = $tipo;

        return $this;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function setDescripcion(string $descripcion): static
    {
        $this->descripcion = $descripcion;

        return $this;
    }

    public function isVisto(): ?bool
    {
        return $this->visto;
    }

    public function setVisto(bool $visto): static
    {
        $this->visto = $visto;

        return $this;
    }

    public function setFecha(string $fecha): static
    {
        $dateTime = \DateTime::createFromFormat('d/m/Y', $fecha);

        if ($dateTime === false) {
            throw new \InvalidArgumentException('Fecha de creación no válida: ' . $fecha);
        }

        $this->fecha = $dateTime;

        return $this;
    }

    public function getFecha(): ?string
    {
        return $this->fecha?->format('d/m/Y');
    }

    public function getUsuario(): ?Usuario
    {
        return $this->usuario;
    }

    public function setUsuario(?Usuario $usuario): static
    {
        $this->usuario = $usuario;

        return $this;
    }
}
