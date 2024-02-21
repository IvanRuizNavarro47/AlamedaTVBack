<?php

namespace App\Entity;

use App\Repository\CanalRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CanalRepository::class)]
#[ORM\Table(name: "canal", schema: "alamedatv")]
class Canal
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 500)]
    private ?string $descripcion = null;

    #[ORM\Column(length: 500)]
    private ?string $url_imagen = null;

    #[ORM\Column(type: "datetime")]
    private ?\DateTimeInterface $fecha_creacion = null;

    #[ORM\OneToOne(targetEntity: Usuario::class,cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(name: "id_usuario", nullable: false)]
    private ?Usuario $usuario = null;

    #[ORM\OneToMany(mappedBy: 'id_canal', targetEntity: Video::class)]
    private Collection $videos;

    #[ORM\OneToMany(mappedBy: 'id_canal', targetEntity: Suscripcion::class)]
    private Collection $suscriptores;

    public function __construct()
    {
        $this->videos = new ArrayCollection();
        $this->suscriptores = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getUrlImagen(): ?string
    {
        return $this->url_imagen;
    }

    public function setUrlImagen(string $url_imagen): static
    {
        $this->url_imagen = $url_imagen;

        return $this;
    }

    public function setFechaCreacion(string $fecha_creacion): static
    {
        $dateTime = \DateTime::createFromFormat('d/m/Y', $fecha_creacion);

        if ($dateTime === false) {
            throw new \InvalidArgumentException('Fecha de creación no válida: ' . $fecha_creacion);
        }

        $this->fecha_creacion = $dateTime;

        return $this;
    }

    public function getFechaCreacion(): ?string
    {
        return $this->fecha_creacion?->format('d/m/Y');
    }

    public function getUsuario(): ?Usuario
    {
        return $this->usuario;
    }

    public function setUsuario(Usuario $usuario): static
    {
        $this->usuario = $usuario;

        return $this;
    }

    /**
     * @return Collection<int, Video>
     */
    public function getVideos(): Collection
    {
        return $this->videos;
    }

    public function addVideo(Video $video): static
    {
        if (!$this->videos->contains($video)) {
            $this->videos->add($video);
            $video->setIdCanal($this);
        }

        return $this;
    }

    public function removeVideo(Video $video): static
    {
        if ($this->videos->removeElement($video)) {
            // set the owning side to null (unless already changed)
            if ($video->getIdCanal() === $this) {
                $video->setIdCanal(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Suscripcion>
     */
    public function getSuscriptores(): Collection
    {
        return $this->suscriptores;
    }

    public function addSuscriptore(Suscripcion $suscriptor): static
    {
        if (!$this->suscriptores->contains($suscriptor)) {
            $this->suscriptores->add($suscriptor);
            $suscriptor->setIdCanal($this);
        }

        return $this;
    }

    public function removeSuscriptor(Suscripcion $suscriptor): static
    {
        if ($this->suscriptores->removeElement($suscriptor)) {
            // set the owning side to null (unless already changed)
            if ($suscriptor->getIdCanal() === $this) {
                $suscriptor->setIdCanal(null);
            }
        }

        return $this;
    }
}
