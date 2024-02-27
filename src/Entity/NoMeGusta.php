<?php

namespace App\Entity;

use App\Repository\NoMeGustaRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: NoMeGustaRepository::class)]
#[ORM\Table(name: "no_me_gusta", schema: "alamedatv")]
class NoMeGusta
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?bool $no_me_gusta = null;

    #[ORM\ManyToOne(inversedBy: 'noMeGustas')]
    #[ORM\JoinColumn(nullable: false, name:"id_video")]
    private ?Video $video = null;

    #[ORM\ManyToOne(inversedBy: 'noMeGustas')]
    #[ORM\JoinColumn(nullable: false, name:"id_usuario")]
    private ?Usuario $usuario = null;

    public function getId(): ?int
    {
        return $this->id;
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


