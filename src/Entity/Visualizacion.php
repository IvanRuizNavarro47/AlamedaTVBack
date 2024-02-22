<?php

namespace App\Entity;

use App\Repository\VisualizacionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VisualizacionRepository::class)]
#[ORM\Table(name: "visualizacion", schema: "alamedatv")]
class Visualizacion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'visualizaciones')]
    #[ORM\JoinColumn(name: "id_video", nullable: false)]
    private ?Video $video = null;

    #[ORM\ManyToOne(inversedBy: 'videosVistos')]
    #[ORM\JoinColumn(name: "id_usuario", nullable: false)]
    private ?Usuario $usuario = null;

    public function getId(): ?int
    {
        return $this->id;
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
