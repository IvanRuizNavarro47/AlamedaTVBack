<?php

namespace App\Entity;

use App\Repository\MensajeRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MensajeRepository::class)]
#[ORM\Table(name: "mensaje", schema: "alamedatv")]
class Mensaje
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'mensajesEnviados')]
    #[ORM\JoinColumn(nullable: false, name:"id_emisor")]
    private ?Usuario $id_emisor = null;

    #[ORM\ManyToOne(inversedBy: 'mensajesRecibidos')]
    #[ORM\JoinColumn(nullable: false, name:"id_receptor")]
    private ?Usuario $id_receptor = null;

    #[ORM\Column(length: 500)]
    private ?string $mensaje = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, name: "fecha_hora")]
    private ?\DateTimeInterface $fecha = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdEmisor(): ?Usuario
    {
        return $this->id_emisor;
    }

    public function setIdEmisor(?Usuario $id_emisor): static
    {
        $this->id_emisor = $id_emisor;

        return $this;
    }

    public function getIdReceptor(): ?Usuario
    {
        return $this->id_receptor;
    }

    public function setIdReceptor(?Usuario $id_receptor): static
    {
        $this->id_receptor = $id_receptor;

        return $this;
    }

    public function getMensaje(): ?string
    {
        return $this->mensaje;
    }

    public function setMensaje(string $mensaje): static
    {
        $this->mensaje = $mensaje;

        return $this;
    }

    public function getFecha(): ?\DateTimeInterface
    {
        return $this->fecha;
    }

    public function setFecha(\DateTimeInterface $fecha): static
    {
        $this->fecha = $fecha;

        return $this;
    }
}
