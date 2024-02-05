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

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $fecha_publicacion = null;

//    #[ORM\OneToMany(mappedBy: 'comentario', targetEntity: self::class)]
//    private Collection $respuestas;

//    #[ORM\ManyToOne(inversedBy: 'comentarios')]
//    #[ORM\JoinColumn(nullable: false, name:"id_video")]
//    private ?Video $id_video = null;
    #[ORM\ManyToOne(targetEntity: Video::class)]
    #[ORM\JoinColumn(name: "id_video", referencedColumnName: "id", nullable: true)]
    private Video $video;

//    #[ORM\ManyToOne(inversedBy: 'comentarios')]
//    #[ORM\JoinColumn(nullable: false, name:"id_usuario")]
//    private ?Usuario $id_usuario = null;

    #[ORM\ManyToOne(targetEntity: Usuario::class)]
    #[ORM\JoinColumn(name: "id_usuario", referencedColumnName: "id", nullable: true)]
    private Usuario $usuario;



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

    public function getFechaPublicacion(): ?\DateTimeInterface
    {
        return $this->fecha_publicacion;
    }

    public function setFechaPublicacion(\DateTimeInterface $fecha_publicacion): static
    {
        $this->fecha_publicacion = $fecha_publicacion;

        return $this;
    }

    public function getIdComentario(): ?self
    {
        return $this->id_comentario;
    }

    public function setIdComentario(?self $id_comentario): static
    {
        $this->id_comentario = $id_comentario;

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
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
