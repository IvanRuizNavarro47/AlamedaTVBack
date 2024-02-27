<?php

namespace App\Entity;

use App\Repository\SuscripcionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SuscripcionRepository::class)]
#[ORM\Table(name: "subscripcion", schema: "alamedatv")]
class Suscripcion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'suscriptores')]
    #[ORM\JoinColumn(name: "id_canal", nullable: false)]
    private ?Canal $canal = null;

    #[ORM\ManyToOne(inversedBy: 'suscripciones')]
    #[ORM\JoinColumn(name: "id_usuario", nullable: false)]
    private ?Usuario $suscriptor = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCanal(): ?Canal
    {
        return $this->canal;
    }

    public function setCanal(?Canal $canal): static
    {
        $this->canal = $canal;

        return $this;
    }

    public function getSuscriptor(): ?Usuario
    {
        return $this->suscriptor;
    }

    public function setSuscriptor(?Usuario $suscriptor): static
    {
        $this->suscriptor = $suscriptor;

        return $this;
    }
}
