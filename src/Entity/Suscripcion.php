<?php

namespace App\Entity;

use App\Repository\SuscripcionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SuscripcionRepository::class)]
#[ORM\Table(name: "suscripcion", schema: "alamedatv")]
class Suscripcion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'suscriptores')]
    #[ORM\JoinColumn(nullable: false, name:"id_canal")]
    private ?Canal $id_canal = null;

    #[ORM\ManyToOne(inversedBy: 'suscripciones')]
    #[ORM\JoinColumn(nullable: false,name:"id_suscriptor")]
    private ?Usuario $id_suscriptor = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getIdSuscriptor(): ?Usuario
    {
        return $this->id_suscriptor;
    }

    public function setIdSuscriptor(?Usuario $id_suscriptor): static
    {
        $this->id_suscriptor = $id_suscriptor;

        return $this;
    }
}
