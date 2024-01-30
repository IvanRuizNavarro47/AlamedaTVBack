<?php

namespace App\Entity;

use App\Repository\SusbcripcionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SubscripcionRepository::class)]
#[ORM\Table(name: "subscripcion", schema: "alamedatv")]
class Subscripcion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'subscriptores')]
    #[ORM\JoinColumn(name: "id_canal", nullable: false)]
    private ?Canal $canal = null;

    #[ORM\ManyToOne(inversedBy: 'subscripciones')]
    #[ORM\JoinColumn(name: "id_usuario", nullable: false)]
    private ?Usuario $subscriptor = null;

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

    public function getIdSubscriptor(): ?Usuario
    {
        return $this->id_subscriptor;
    }

    public function setIdSubscriptor(?Usuario $id_subscriptor): static
    {
        $this->id_subscriptor = $id_subscriptor;

        return $this;
    }
}
