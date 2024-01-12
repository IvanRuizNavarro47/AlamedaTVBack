<?php

namespace App\Entity;

use App\Repository\ValoracionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ValoracionRepository::class)]
#[ORM\Table(name: "valoracion", schema: "alamedatv")]
class Valoracion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?bool $me_gusta = null;

    #[ORM\Column]
    private ?bool $no_me_gusta = null;

    #[ORM\Column(length: 11)]
    private ?string $tipo = null;

    #[ORM\ManyToOne(inversedBy: 'valoraciones')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Usuario $id_usuario = null;

    #[ORM\ManyToOne(inversedBy: 'valoraciones')]
    private ?Video $id_video = null;

    #[ORM\ManyToOne(inversedBy: 'valoraciones')]
    private ?Comentario $id_comentario = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function isMeGusta(): ?bool
    {
        return $this->me_gusta;
    }

    public function setMeGusta(bool $me_gusta): static
    {
        $this->me_gusta = $me_gusta;

        return $this;
    }

    public function isNoMeGusta(): ?bool
    {
        return $this->no_me_gusta;
    }

    public function setNoMeGusta(bool $no_me_gusta): static
    {
        $this->no_me_gusta = $no_me_gusta;

        return $this;
    }

    public function getTipo(): ?string
    {
        return $this->tipo;
    }

    public function setTipo(string $tipo): static
    {
        $this->tipo = $tipo;

        return $this;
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

    public function getIdVideo(): ?Video
    {
        return $this->id_video;
    }

    public function setIdVideo(?Video $id_video): static
    {
        $this->id_video = $id_video;

        return $this;
    }

    public function getIdComentario(): ?Comentario
    {
        return $this->id_comentario;
    }

    public function setIdComentario(?Comentario $id_comentario): static
    {
        $this->id_comentario = $id_comentario;

        return $this;
    }
}
