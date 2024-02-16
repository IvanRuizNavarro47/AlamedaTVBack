<?php

namespace App\Entity;

use App\Repository\ComentarioRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;



#[ORM\Entity(repositoryClass: ComentarioRepository::class)]
#[ORM\Table(name: "comentario", schema: "alamedatv")]
class Comentario
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 500)]
    private ?string $contenido = null;

    #[ORM\Column(type: "datetime")]
    private ?\DateTimeInterface $fecha_publicacion = null;

    #[ORM\OneToMany(mappedBy: 'id_comentario', targetEntity: self::class)]
    private Collection $respuestas;

    #[ORM\ManyToOne(inversedBy: 'comentarios')]
    #[ORM\JoinColumn(nullable: false, name:"id_video")]
    private ?Video $id_video = null;

    #[ORM\ManyToOne(inversedBy: 'comentarios')]
    #[ORM\JoinColumn(nullable: false, name:"id_usuario")]
    private ?Usuario $id_usuario = null;



//    public function __construct()
//    {
//        $this->respuestas = new ArrayCollection();
//    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getContenido(): ?string
    {
        return $this->contenido;
    }

    public function setContenido(string $contenido): static
    {
        $this->contenido = $contenido;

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

    /**
     * @return Collection<int, self>
     */
    public function getRespuestas(): Collection
    {
        return $this->respuestas;
    }

    public function addRespuesta(self $respuesta): static
    {
        if (!$this->respuestas->contains($respuesta)) {
            $this->respuestas->add($respuesta);
            $respuesta->setIdComentario($this);
        }

        return $this;
    }

    public function removeRespuesta(self $respuesta): static
    {
        if ($this->respuestas->removeElement($respuesta)) {
            // set the owning side to null (unless already changed)
            if ($respuesta->getIdComentario() === $this) {
                $respuesta->setIdComentario(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getIdVideo(): ?Video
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
