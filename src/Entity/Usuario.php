<?php

namespace App\Entity;

use App\Repository\UsuarioRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use phpDocumentor\Reflection\Types\Boolean;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use JMS\Serializer\Annotation as JMS;

#[ORM\Entity(repositoryClass: UsuarioRepository::class)]
#[ORM\Table(name: "usuario", schema: "alamedatv")]
class Usuario implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $username = null;

    #[ORM\Column(length: 50)]
    private ?string $password = null;

    #[ORM\ManyToOne(inversedBy: 'usuarios')]
    #[ORM\JoinColumn(nullable: false, name:"id_rol")]
    #[JMS\MaxDepth(1)]
    private ?Rol $rol = null;

    #[ORM\Column(length: 50)]
    private ?string $nombre = null;

    #[ORM\Column(length: 100)]
    private ?string $apellidos = null;

    /**
     * @ORM\Column(type="date")
     */
    #[ORM\Column(type: "datetime")]
    private ?\DateTimeInterface $fecha_nacimiento = null;

    #[ORM\Column(length: 100)]
    private ?string $email = null;

    #[ORM\Column(name: "cuenta_verificada")]
    private ?bool $cuenta_verificada = null;

    #[ORM\OneToOne(mappedBy: 'usuario', cascade: ['persist', 'remove'])]
    private ?Canal $canal = null;

    #[ORM\OneToMany(mappedBy: 'id_usuario', targetEntity: Comentario::class)]
    private Collection $comentarios;

    #[ORM\OneToMany(mappedBy: 'id_usuario', targetEntity: Notificacion::class)]
    private Collection $notificaciones;

    #[ORM\OneToMany(mappedBy: 'id_subscriptor', targetEntity: Suscripcion::class)]
    private Collection $subscripciones;

    #[ORM\OneToMany(mappedBy: 'id_emisor', targetEntity: Mensaje::class)]
    private Collection $mensajesEnviados;

    #[ORM\OneToMany(mappedBy: 'id_receptor', targetEntity: Mensaje::class)]
    private Collection $mensajesRecibidos;

    #[ORM\OneToMany(mappedBy: 'id_usuario', targetEntity: Visualizacion::class)]
    private Collection $videosVistos;

    #[ORM\OneToMany(mappedBy: 'id_usuario', targetEntity: TokenAcceso::class)]
    private Collection $tokenAccesos;

    #[ORM\OneToMany(mappedBy: 'id_usuario', targetEntity: MeGusta::class)]
    private Collection $meGustas;

    #[ORM\OneToMany(mappedBy: 'id_usuario', targetEntity: NoMeGusta::class)]
    private Collection $noMeGustas;

    private $resetToken;


    public function __construct()
    {
        $this->comentarios = new ArrayCollection();
        $this->notificaciones = new ArrayCollection();
        $this->subscripciones = new ArrayCollection();
        $this->mensajesEnviados = new ArrayCollection();
        $this->mensajesRecibidos = new ArrayCollection();
        $this->videosVistos = new ArrayCollection();
        $this->tokenAccesos = new ArrayCollection();
        $this->meGustas = new ArrayCollection();
        $this->noMeGustas = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getVerficado(): ?bool
    {
        return $this->cuenta_verificada;
    }

    public function setVerificado(bool $cuenta_verificada): static
    {
        $this->cuenta_verificada = $cuenta_verificada;

        return $this;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getRol(): ?Rol
    {
        return $this->rol;
    }

    public function setRol(?Rol $rol): static
    {
        $this->rol = $rol;
        return $this;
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

    public function getApellidos(): ?string
    {
        return $this->apellidos;
    }

    public function setApellidos(string $apellidos): static
    {
        $this->apellidos = $apellidos;

        return $this;
    }

    public function getFechaNacimiento(): ?string
    {
        return $this->fecha_nacimiento->format('d/m/Y');
    }

    public function setFechaNacimiento(string $fecha_nacimiento): static
    {
        // Ajustar el formato para que coincida con el formato real de la cadena de fecha
        $dateTime = \DateTime::createFromFormat('d/m/Y', $fecha_nacimiento);

        if ($dateTime === false) {
            // Manejar el error de análisis de fecha aquí, lanzar una excepción o devolver un valor predeterminado según sea necesario.
            throw new \InvalidArgumentException('Fecha de nacimiento no válida: ' . $fecha_nacimiento);
        }

        $this->fecha_nacimiento = $dateTime;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getCanal(): ?Canal
    {
        return $this->canal;
    }

    public function setCanal(Canal $canal): static
    {
        // set the owning side of the relation if necessary
        if ($canal->getUsuario() !== $this) {
            $canal->setUsuario($this);
        }

        $this->canal = $canal;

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
            $comentario->setIdUsuario($this);
        }

        return $this;
    }

    public function removeComentario(Comentario $comentario): static
    {
        if ($this->comentarios->removeElement($comentario)) {
            // set the owning side to null (unless already changed)
            if ($comentario->getUsuario() === $this) {
                $comentario->setUsuario(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Notificacion>
     */
    public function getNotificaciones(): Collection
    {
        return $this->notificaciones;
    }

    public function addNotificacione(Notificacion $notificaciones): static
    {
        if (!$this->notificaciones->contains($notificaciones)) {
            $this->notificaciones->add($notificaciones);
            $notificaciones->setIdUsuario($this);
        }

        return $this;
    }

    public function removeNotificaciones(Notificacion $notificaciones): static
    {
        if ($this->notificaciones->removeElement($notificaciones)) {
            // set the owning side to null (unless already changed)
            if ($notificaciones->getIdUsuario() === $this) {
                $notificaciones->setIdUsuario(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Suscripcion>
     */
    public function getSubscripciones(): Collection
    {
        return $this->subscripciones;
    }

    public function addSubscripciones(Suscripcion $subscripciones): static
    {
        if (!$this->subscripciones->contains($subscripciones)) {
            $this->subscripciones->add($subscripciones);
            $subscripciones->setIdSubscriptor($this);
        }

        return $this;
    }

    public function removeSubscripciones(Suscripcion $subscripciones): static
    {
        if ($this->subscripciones->removeElement($subscripciones)) {
            // set the owning side to null (unless already changed)
            if ($subscripciones->getIdSubscriptor() === $this) {
                $subscripciones->setIdSubscriptor(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Mensaje>
     */
    public function getMensajesEnviados(): Collection
    {
        return $this->mensajesEnviados;
    }

    public function addMensajesEnviado(Mensaje $mensajesEnviado): static
    {
        if (!$this->mensajesEnviados->contains($mensajesEnviado)) {
            $this->mensajesEnviados->add($mensajesEnviado);
            $mensajesEnviado->setIdEmisor($this);
        }

        return $this;
    }

    public function removeMensajesEnviado(Mensaje $mensajesEnviado): static
    {
        if ($this->mensajesEnviados->removeElement($mensajesEnviado)) {
            // set the owning side to null (unless already changed)
            if ($mensajesEnviado->getIdEmisor() === $this) {
                $mensajesEnviado->setIdEmisor(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Mensaje>
     */
    public function getMensajesRecibidos(): Collection
    {
        return $this->mensajesRecibidos;
    }

    public function addMensajesRecibido(Mensaje $mensajesRecibido): static
    {
        if (!$this->mensajesRecibidos->contains($mensajesRecibido)) {
            $this->mensajesRecibidos->add($mensajesRecibido);
            $mensajesRecibido->setIdReceptor($this);
        }

        return $this;
    }

    public function removeMensajesRecibido(Mensaje $mensajesRecibido): static
    {
        if ($this->mensajesRecibidos->removeElement($mensajesRecibido)) {
            // set the owning side to null (unless already changed)
            if ($mensajesRecibido->getIdReceptor() === $this) {
                $mensajesRecibido->setIdReceptor(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Visualizacion>
     */
    public function getVideosVistos(): Collection
    {
        return $this->videosVistos;
    }

    public function addVideosVisto(Visualizacion $videosVisto): static
    {
        if (!$this->videosVistos->contains($videosVisto)) {
            $this->videosVistos->add($videosVisto);
            $videosVisto->setIdUsuario($this);
        }

        return $this;
    }

    public function removeVideosVisto(Visualizacion $videosVisto): static
    {
        if ($this->videosVistos->removeElement($videosVisto)) {
            // set the owning side to null (unless already changed)
            if ($videosVisto->getIdUsuario() === $this) {
                $videosVisto->setIdUsuario(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, TokenAcceso>
     */
    public function getTokenAccesos(): Collection
    {
        return $this->tokenAccesos;
    }

    public function addTokenAcceso(TokenAcceso $tokenAcceso): static
    {
        if (!$this->tokenAccesos->contains($tokenAcceso)) {
            $this->tokenAccesos->add($tokenAcceso);
            $tokenAcceso->setIdUsuario($this);
        }

        return $this;
    }

    public function removeTokenAcceso(TokenAcceso $tokenAcceso): static
    {
        if ($this->tokenAccesos->removeElement($tokenAcceso)) {
            // set the owning side to null (unless already changed)
            if ($tokenAcceso->getIdUsuario() === $this) {
                $tokenAcceso->setIdUsuario(null);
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
            $meGusta->setIdUsuario($this);
        }

        return $this;
    }

    public function removeMeGusta(MeGusta $meGusta): static
    {
        if ($this->meGustas->removeElement($meGusta)) {
            // set the owning side to null (unless already changed)
            if ($meGusta->getIdUsuario() === $this) {
                $meGusta->setIdUsuario(null);
            }
        }

        return $this;
    }

    public function getRoles(): array
    {
        $roles = [];

        // Asegúrate de que $this->rol sea un objeto Rol antes de intentar acceder a su propiedad
        if ($this->rol instanceof Rol) {
            $roles[] = $this->rol->getNombre();
        }

        // Agregar otros roles si es necesario

        return $roles;
    }

    public function eraseCredentials()
    {
        // TODO: Implement eraseCredentials() method.
    }

    public function getUserIdentifier(): string
    {
        return $this-> getUsername();
    }

    public function getResetToken(): ?string
    {
        return $this->resetToken;
    }

    public function setResetToken(?string $resetToken): self
    {
        $this->resetToken = $resetToken;

        return $this;
    }
}
