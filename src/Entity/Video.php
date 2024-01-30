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

    #[ORM\ManyToOne(inversedBy: 'videos')]
    #[ORM\JoinColumn(name: "id_canal", nullable: false)]
    private ?Canal $id_canal = null;

    #[ORM\OneToMany(mappedBy: 'id_video', targetEntity: Comentario::class)]
    private Collection $comentarios;

    #[ORM\OneToMany(mappedBy: 'id_video', targetEntity: EtiquetaVideo::class)]
    private Collection $etiquetas;

    #[ORM\OneToMany(mappedBy: 'id_video', targetEntity: Visualizacion::class)]
    private Collection $visualizaciones;

    #[ORM\OneToMany(mappedBy: 'id_video', targetEntity: MeGusta::class)]
    private Collection $meGustas;

    #[ORM\OneToMany(mappedBy: 'id_video', targetEntity: NoMeGusta::class)]
    private Collection $noMeGustas;

    public function __construct()
    {
        $this->comentarios = new ArrayCollection();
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

    public function setFechaPublicacion(string $fecha_publicacion): static
    {
        $dateTime = \DateTime::createFromFormat('d/m/Y', $fecha_publicacion);

        if ($dateTime === false) {
            throw new \InvalidArgumentException('Fecha de creación no válida: ' . $fecha_publicacion);
        }

        $this->fecha_publicacion = $dateTime;

        return $this;
    }

    public function getFechaPublicacion(): ?string
    {
        return $this->fecha_publicacion?->format('d/m/Y');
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

    public function getIdCanal(): ?Canal
    {
        return $this->id_canal;
    }

    public function setIdCanal(?Canal $id_canal): static
    {
        $this->id_canal = $id_canal;

        return $this;
    }

    /**
     * @return Collection<int, Comentario>
     */
    public function getComentarios(): Collection
    {
        return $this->comentarios;
    }

    public function addComentario(Comentario $comentario): static
    {
        if (!$this->comentarios->contains($comentario)) {
            $this->comentarios->add($comentario);
            $comentario->setIdVideo($this);
        }

        return $this;
    }

    public function removeComentario(Comentario $comentario): static
    {
        if ($this->comentarios->removeElement($comentario)) {
            // set the owning side to null (unless already changed)
            if ($comentario->getIdVideo() === $this) {
                $comentario->setIdVideo(null);
            }
        }

        return $this;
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
            $etiqueta->setIdVideo($this);
        }

        return $this;
    }

    public function removeEtiqueta(EtiquetaVideo $etiqueta): static
    {
        if ($this->etiquetas->removeElement($etiqueta)) {
            // set the owning side to null (unless already changed)
            if ($etiqueta->getIdVideo() === $this) {
                $etiqueta->setIdVideo(null);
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

    public function addVisualizacione(Visualizacion $visualizacione): static
    {
        if (!$this->visualizaciones->contains($visualizacione)) {
            $this->visualizaciones->add($visualizacione);
            $visualizacione->setIdVideo($this);
        }

        return $this;
    }

    public function removeVisualizacione(Visualizacion $visualizacione): static
    {
        if ($this->visualizaciones->removeElement($visualizacione)) {
            // set the owning side to null (unless already changed)
            if ($visualizacione->getIdVideo() === $this) {
                $visualizacione->setIdVideo(null);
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
            $meGusta->setIdVideo($this);
        }

        return $this;
    }

    public function removeMeGusta(MeGusta $meGusta): static
    {
        if ($this->meGustas->removeElement($meGusta)) {
            // set the owning side to null (unless already changed)
            if ($meGusta->getIdVideo() === $this) {
                $meGusta->setIdVideo(null);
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
            $noMeGusta->setIdVideo($this);
        }

        return $this;
    }

    public function removeNoMeGusta(NoMeGusta $noMeGusta): static
    {
        if ($this->noMeGustas->removeElement($noMeGusta)) {
            // set the owning side to null (unless already changed)
            if ($noMeGusta->getIdVideo() === $this) {
                $noMeGusta->setIdVideo(null);
            }
        }

        return $this;
    }
}
