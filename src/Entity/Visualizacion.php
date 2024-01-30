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
    private ?Video $id_video = null;

    #[ORM\ManyToOne(inversedBy: 'videosVistos')]
    #[ORM\JoinColumn(name: "id_usuario", nullable: false)]
    private ?Usuario $id_usuario = null;

    public function getId(): ?int
    {
        return $this->id;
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
