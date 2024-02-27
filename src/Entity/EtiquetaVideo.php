<?php

namespace App\Entity;

use App\Repository\EtiquetaVideoRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EtiquetaVideoRepository::class)]
#[ORM\Table(name: "etiqueta_video", schema: "alamedatv")]
class EtiquetaVideo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'videos')]
    #[ORM\JoinColumn(nullable: false, name:"id_etiqueta")]
    private ?Etiqueta $etiqueta = null;

    #[ORM\ManyToOne(inversedBy: 'etiquetas')]
    #[ORM\JoinColumn(nullable: false, name:"id_video")]
    private ?Video $video = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEtiqueta(): ?Etiqueta
    {
        return $this->etiqueta;
    }

    public function setEtiqueta(?Etiqueta $etiqueta): static
    {
        $this->etiqueta = $etiqueta;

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
}
