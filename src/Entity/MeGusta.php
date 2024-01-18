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
    private ?Video $id_video = null;

    #[ORM\ManyToOne(inversedBy: 'meGustas')]
    #[ORM\JoinColumn(nullable: false, name:"id_usuario")]
    private ?Usuario $id_usuario = null;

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

    public function getIdVideo(): ?Video
    {
        return $this->id_video;
    }

    public function setIdVideo(?Video $id_video): static
    {
        $this->id_video = $id_video;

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
}
