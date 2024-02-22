<?php

namespace App\Entity;

use App\Repository\MeGustaRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MeGustaRepository::class)]
#[ORM\Table(name: "me_gusta", schema: "alamedatv")]
class MeGusta
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?bool $me_gusta = null;

    #[ORM\ManyToOne(inversedBy: 'meGustas')]
    #[ORM\JoinColumn(nullable: false, name:"id_video")]
    private ?Video $video = null;

    #[ORM\ManyToOne(inversedBy: 'meGustas')]
    #[ORM\JoinColumn(nullable: false, name:"id_usuario")]
    private ?Usuario $usuario = null;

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

    public function getVideo(): ?Video
    {
        return $this->video;
    }

    public function setVideo(?Video $video): static
    {
        $this->video = $video;

        return $this;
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
