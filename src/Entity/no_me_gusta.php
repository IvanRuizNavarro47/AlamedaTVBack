<?php

namespace App\Entity;

use App\Repository\NoMeGustaRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(RepositoryClass: no_me_gustaRepository::class)]
class no_me_gusta
{

    #[ORM\id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'noMeGustas')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Video $id_video = null;


    #[ORM\ManyToOne(inversedBy: 'noMeGustaRecibidos')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Usuario $id_usuario = null;

            public function getId(): ?int
            {
                return $this->id;
            }

            public function isnoMeGusta(): ?bool
             {
                 return $this->no_me_gusta;
             }

             public function setnoMeGusta(bool $no_me_gusta): static
             {
                 $this->no_me_gusta = $no_me_gusta;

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