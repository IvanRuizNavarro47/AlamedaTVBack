<?php

namespace App\Entity;

use App\Repository\TipoNotificacionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TipoNotificacionRepository::class)]
#[ORM\Table(name: "tipo_notificacion", schema: "alamedatv")]
class TipoNotificacion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nombre = null;

    #[ORM\OneToMany(mappedBy: 'id_tipo_notificacion', targetEntity: Notificacion::class)]
    private Collection $notificaciones;

    public function __construct()
    {
        $this->notificaciones = new ArrayCollection();
    }

    /**
     * @return Collection<int, Notificacion>
     */
    public function getNotificacion(): Collection
    {
        return $this->notificaciones;
    }

    public function addNotificacion(Notificacion $notificacion): static
    {
        if (!$this->notificaciones->contains($notificacion)) {
            $this->notificaciones->add($notificacion);
            $notificacion->setIdTipoNotificacion($this);
        }

        return $this;
    }

    public function removeNotificacion(Notificacion $notificacion): static
    {
        if ($this->notificaciones->removeElement($notificacion)) {
            // set the owning side to null (unless already changed)
            if ($notificacion->getIdTipoNotificacion() === $this) {
                $notificacion->setIdTipoNotificacion(null);
            }
        }

        return $this;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): static
    {
        $this->nombre = $nombre;

        return $this;
    }
}
