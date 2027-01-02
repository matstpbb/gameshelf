<?php

namespace App\Entity;

use App\Repository\JeuRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: JeuRepository::class)]
class Jeu
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Le titre est obligatoire.')]
    #[Assert\Length(max: 255, maxMessage: 'Ce champ ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $titre = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'La plateforme est obligatoire.')]
    #[Assert\Length(max: 255, maxMessage: 'Ce champ ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $plateforme = null;

    #[ORM\Column(length: 13)]
    #[Assert\NotBlank(message: 'Le code EAN est obligatoire.')]
    #[Assert\Regex(pattern: '/^\d{13}$/', message: 'Le code EAN doit contenir exactement 13 chiffres.')]
    private ?string $ean = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'L’adresse de la jaquette est obligatoire.')]
    #[Assert\Url(message: 'Cette adresse web n’est pas valide.', requireTld: true)]
    #[Assert\Length(max: 255, maxMessage: 'Ce champ ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $jaquette = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Assert\NotBlank(message: 'La date de sortie est obligatoire.')]
    private ?\DateTimeImmutable $dateSortie = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Le résumé est obligatoire.')]
    #[Assert\Length(min: 20, minMessage: 'Le résumé doit contenir au moins {{ limit }} caractères.')]
    private ?string $resume = null;

    #[ORM\Column(nullable: true)]
    #[Assert\GreaterThan(value: 0, message: 'La durée de vie doit être supérieure à 0.')]
    private ?int $dureeVie = null;

    #[ORM\ManyToOne(inversedBy: 'jeux')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotBlank(message: 'L’éditeur est obligatoire.')]
    private ?Editeur $editeur = null;

    /**
     * @var Collection<int, Studio>
     */
    #[ORM\ManyToMany(targetEntity: Studio::class, inversedBy: 'jeux')]
    private Collection $studios;

    /**
     * @var Collection<int, Exemplaire>
     */
    #[ORM\OneToMany(targetEntity: Exemplaire::class, mappedBy: 'jeu')]
    private Collection $exemplaires;

    // Fixé par le contrôleur, jamais par le formulaire.
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $createdBy = null;

    public function __construct()
    {
        $this->studios = new ArrayCollection();
        $this->exemplaires = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(?string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getPlateforme(): ?string
    {
        return $this->plateforme;
    }

    public function setPlateforme(?string $plateforme): static
    {
        $this->plateforme = $plateforme;

        return $this;
    }

    public function getEan(): ?string
    {
        return $this->ean;
    }

    public function setEan(?string $ean): static
    {
        $this->ean = $ean;

        return $this;
    }

    public function getJaquette(): ?string
    {
        return $this->jaquette;
    }

    public function setJaquette(?string $jaquette): static
    {
        $this->jaquette = $jaquette;

        return $this;
    }

    public function getDateSortie(): ?\DateTimeImmutable
    {
        return $this->dateSortie;
    }

    public function setDateSortie(?\DateTimeImmutable $dateSortie): static
    {
        $this->dateSortie = $dateSortie;

        return $this;
    }

    public function getResume(): ?string
    {
        return $this->resume;
    }

    public function setResume(?string $resume): static
    {
        $this->resume = $resume;

        return $this;
    }

    public function getDureeVie(): ?int
    {
        return $this->dureeVie;
    }

    public function setDureeVie(?int $dureeVie): static
    {
        $this->dureeVie = $dureeVie;

        return $this;
    }

    public function getEditeur(): ?Editeur
    {
        return $this->editeur;
    }

    public function setEditeur(?Editeur $editeur): static
    {
        $this->editeur = $editeur;

        return $this;
    }

    /**
     * @return Collection<int, Studio>
     */
    public function getStudios(): Collection
    {
        return $this->studios;
    }

    public function addStudio(Studio $studio): static
    {
        if (!$this->studios->contains($studio)) {
            $this->studios->add($studio);
        }

        return $this;
    }

    public function removeStudio(Studio $studio): static
    {
        $this->studios->removeElement($studio);

        return $this;
    }

    /**
     * @return Collection<int, Exemplaire>
     */
    public function getExemplaires(): Collection
    {
        return $this->exemplaires;
    }

    public function addExemplaire(Exemplaire $exemplaire): static
    {
        if (!$this->exemplaires->contains($exemplaire)) {
            $this->exemplaires->add($exemplaire);
            $exemplaire->setJeu($this);
        }

        return $this;
    }

    public function removeExemplaire(Exemplaire $exemplaire): static
    {
        if ($this->exemplaires->removeElement($exemplaire)) {
            // set the owning side to null (unless already changed)
            if ($exemplaire->getJeu() === $this) {
                $exemplaire->setJeu(null);
            }
        }

        return $this;
    }

    public function getCreatedBy(): ?User
    {
        return $this->createdBy;
    }

    public function setCreatedBy(?User $createdBy): static
    {
        $this->createdBy = $createdBy;

        return $this;
    }
}
