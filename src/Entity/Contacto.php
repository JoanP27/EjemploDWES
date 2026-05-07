<?php

namespace App\Entity;

use App\Repository\ContactoRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Constraints\GreaterThan;

#[ORM\Entity(repositoryClass: ContactoRepository::class)]
class Contacto
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nombre = null;

    #[ORM\Column(length: 255)]
    private ?string $telefono = null;

    #[ORM\Column]
    private ?\DateTime $fechaAlta = null;

    #[ORM\ManyToOne(inversedBy: 'contactos')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Ciudad $ciudad = null;

    #[ORM\Column]
    #[Assert\GreaterThan(17, message: 'Debes ser mayor de {{ compared_value }}')]
    #[Assert\Expression('this.getCiudad().getId() == 1 && value > 15
    ', message: 'Edad incorrecta para alicante')]
    #[Assert\Expression('this.getCiudad().getId() == 2 && value < 18
    ', message: 'Edad incorrecta para valencia')]
    private int $edad = 0;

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

    public function getTelefono(): ?string
    {
        return $this->telefono;
    }

    public function setTelefono(string $telefono): static
    {
        $this->telefono = $telefono;

        return $this;
    }

    public function getFechaAlta(): ?\DateTime
    {
        return $this->fechaAlta;
    }

    public function setFechaAlta(\DateTime $fechaAlta): static
    {
        $this->fechaAlta = $fechaAlta;

        return $this;
    }

    public function __construct()
    {
        $this->fechaAlta = new \DateTime();
    }

    public function getCiudad(): ?Ciudad
    {
        return $this->ciudad;
    }

    public function setCiudad(?Ciudad $ciudad): static
    {
        $this->ciudad = $ciudad;

        return $this;
    }

    public function getEdad(): int
    {
        return $this->edad;
    }

    public function setEdad(int $edad): void
    {
        $this->edad = $edad;
    }
    #[Assert\IsTrue(message: 'La edad es incorrecta para esta ciudad')]
    public function isEdadValid(): bool{
        if(isset($this->ciudad) && $this->ciudad->getId() == 1){
            return $this->edad >= 18;
        }
        return $this->edad >= 25;
    }
}
