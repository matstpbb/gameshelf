<?php

namespace App\Entity;

use App\Enum\EtatExemplaire;
use App\Enum\StatutExemplaire;
use App\Repository\ExemplaireRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ExemplaireRepository::class)]
class Exemplaire
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'exemplaires')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotBlank(message: 'Le jeu est obligatoire.')]
    private ?Jeu $jeu = null;

    #[ORM\Column(enumType: EtatExemplaire::class)]
    #[Assert\NotBlank(message: 'L’état est obligatoire.')]
    private ?EtatExemplaire $etat = null;

    #[ORM\Column(enumType: StatutExemplaire::class)]
    #[Assert\NotBlank(message: 'Le statut est obligatoire.')]
    private ?StatutExemplaire $statut = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: 'Le prix est obligatoire.')]
    #[Assert\GreaterThan(value: 0, message: 'Le prix doit être supérieur à 0.')]
    private ?float $prix = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Assert\NotBlank(message: 'La date d’arrivée est obligatoire.')]
    private ?\DateTimeImmutable $dateEntree = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $remarque = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getJeu(): ?Jeu
    {
        return $this->jeu;
    }

    public function setJeu(?Jeu $jeu): static
    {
        $this->jeu = $jeu;

        return $this;
    }

    public function getEtat(): ?EtatExemplaire
    {
        return $this->etat;
    }

    public function setEtat(?EtatExemplaire $etat): static
    {
        $this->etat = $etat;

        return $this;
    }

    public function getStatut(): ?StatutExemplaire
    {
        return $this->statut;
    }

    public function setStatut(?StatutExemplaire $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getPrix(): ?float
    {
        return $this->prix;
    }

    public function setPrix(?float $prix): static
    {
        $this->prix = $prix;

        return $this;
    }

    public function getDateEntree(): ?\DateTimeImmutable
    {
        return $this->dateEntree;
    }

    public function setDateEntree(?\DateTimeImmutable $dateEntree): static
    {
        $this->dateEntree = $dateEntree;

        return $this;
    }

    public function getRemarque(): ?string
    {
        return $this->remarque;
    }

    public function setRemarque(?string $remarque): static
    {
        $this->remarque = $remarque;

        return $this;
    }
}
