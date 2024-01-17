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
    private ?Etiqueta $id_etiqueta = null;

    #[ORM\ManyToOne(inversedBy: 'etiquetas')]
    #[ORM\JoinColumn(nullable: false, name:"id_video")]
    private ?Video $id_video = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdEtiqueta(): ?Etiqueta
    {
        return $this->id_etiqueta;
    }

    public function setIdEtiqueta(?Etiqueta $id_etiqueta): static
    {
        $this->id_etiqueta = $id_etiqueta;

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
}
