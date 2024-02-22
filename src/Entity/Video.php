<?php

namespace App\Entity;

use App\Repository\VideoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VideoRepository::class)]
#[ORM\Table(name: "video", schema: "alamedatv")]
class Video
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $titulo = null;

    #[ORM\Column(length: 500)]
    private ?string $url = null;

    #[ORM\Column(type: "datetime")]
    private ?\DateTimeInterface $fecha_publicacion = null;

    #[ORM\Column(length: 1000)]
    private ?string $descripcion = null;

    #[ORM\ManyToOne(targetEntity: Canal::class, cascade: ['persist'])]
    #[ORM\JoinColumn(nullable: false, name:"id_canal")]
    private ?Canal $canal = null;

    #[ORM\OneToMany(mappedBy: 'video', targetEntity: EtiquetaVideo::class)]
    private Collection $etiquetas;

    #[ORM\OneToMany(mappedBy: 'video', targetEntity: Visualizacion::class)]
    private Collection $visualizaciones;

    #[ORM\OneToMany(mappedBy: 'video', targetEntity: MeGusta::class)]
    private Collection $meGustas;

    #[ORM\OneToMany(mappedBy: 'video', targetEntity: NoMeGusta::class)]
    private Collection $noMeGustas;

    public function __construct()
    {
        $this->etiquetas = new ArrayCollection();
        $this->visualizaciones = new ArrayCollection();
        $this->meGustas = new ArrayCollection();
        $this->noMeGustas = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitulo(): ?string
    {
        return $this->titulo;
    }

    public function setTitulo(string $titulo): static
    {
        $this->titulo = $titulo;

        return $this;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(string $url): static
    {
        $this->url = $url;

        return $this;
    }

    public function getFechaPublicacion(): ?\DateTimeInterface
    {
        return $this->fecha_publicacion;
    }

    public function setFechaPublicacion(\DateTimeInterface $fecha_publicacion): static
    {
        $this->fecha_publicacion = $fecha_publicacion;

        return $this;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function setDescripcion(string $descripcion): static
    {
        $this->descripcion = $descripcion;

        return $this;
    }

    public function getCanal(): ?Canal
    {
        return $this->canal;
    }

    public function setCanal(?Canal $canal): void
    {
        $this->canal = $canal;
    }

    /**
     * @return Collection<int, EtiquetaVideo>
     */
    public function getEtiquetas(): Collection
    {
        return $this->etiquetas;
    }

    public function addEtiqueta(EtiquetaVideo $etiqueta): static
    {
        if (!$this->etiquetas->contains($etiqueta)) {
            $this->etiquetas->add($etiqueta);
            $etiqueta->setVideo($this);
        }

        return $this;
    }

    public function removeEtiqueta(EtiquetaVideo $etiqueta): static
    {
        if ($this->etiquetas->removeElement($etiqueta)) {
            // set the owning side to null (unless already changed)
            if ($etiqueta->getVideo() === $this) {
                $etiqueta->setVideo(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Visualizacion>
     */
    public function getVisualizaciones(): Collection
    {
        return $this->visualizaciones;
    }

    public function addVisualizaciones(Visualizacion $visualizaciones): static
    {
        if (!$this->visualizaciones->contains($visualizaciones)) {
            $this->visualizaciones->add($visualizaciones);
            $visualizaciones->setVideo($this);
        }

        return $this;
    }

    public function removeVisualizaciones(Visualizacion $visualizaciones): static
    {
        if ($this->visualizaciones->removeElement($visualizaciones)) {
            // set the owning side to null (unless already changed)
            if ($visualizaciones->getVideo() === $this) {
                $visualizaciones->setVideo(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, MeGusta>
     */
    public function getMeGustas(): Collection
    {
        return $this->meGustas;
    }

    public function addMeGusta(MeGusta $meGusta): static
    {
        if (!$this->meGustas->contains($meGusta)) {
            $this->meGustas->add($meGusta);
            $meGusta->setVideo($this);
        }

        return $this;
    }

    public function removeMeGusta(MeGusta $meGusta): static
    {
        if ($this->meGustas->removeElement($meGusta)) {
            // set the owning side to null (unless already changed)
            if ($meGusta->getVideo() === $this) {
                $meGusta->setVideo(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, NoMeGusta>
     */
    public function getNoMeGustas(): Collection
    {
        return $this->noMeGustas;
    }

    public function addNoMeGusta(NoMeGusta $noMeGusta): static
    {
        if (!$this->noMeGustas->contains($noMeGusta)) {
            $this->noMeGustas->add($noMeGusta);
            $noMeGusta->setVideo($this);
        }

        return $this;
    }

    public function removeNoMeGusta(NoMeGusta $noMeGusta): static
    {
        if ($this->noMeGustas->removeElement($noMeGusta)) {
            // set the owning side to null (unless already changed)
            if ($noMeGusta->getVideo() === $this) {
                $noMeGusta->setVideo(null);
            }
        }

        return $this;
    }
}
