<?php

namespace App\Entity;

use App\Repository\VoitureRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Mapping\Annotation as Vich;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use App\Entity\Reservation;

#[ORM\Entity(repositoryClass: VoitureRepository::class)]
#[Vich\Uploadable]
class Voiture
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $marque = null;

    #[ORM\Column(length: 255)]
    private ?string $modele = null;

    #[ORM\Column]
    private ?int $annee = null;

    #[ORM\Column]
    private ?float $prixParJour = null;

    #[ORM\Column(length: 255)]
    private ?string $localisation = null;

    #[ORM\Column(type: 'text')]
    private ?string $description = null;

    #[ORM\Column]
    private ?bool $disponible = true;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;

    #[Vich\UploadableField(mapping: 'voiture_images', fileNameProperty: 'image')]
    #[Assert\File(maxSize: '2M', mimeTypes: ['image/jpeg', 'image/png'])]
    private ?File $imageFile = null;

    #[ORM\ManyToOne(inversedBy: 'voitures')]
    private ?Utilisateur $proprietaire = null;

    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $updatedAt = null;

    public function getId(): ?int { 
        return $this->id; 
    }
    public function getMarque(): ?string { 
        return $this->marque; 
    }
    public function setMarque(string $marque): static {
         $this->marque = $marque; 
         return $this; 
    }

    public function getModele(): ?string {
         return $this->modele; 
    }
    public function setModele(string $modele): static {
         $this->modele = $modele; 
         return $this; 
    }

    public function getAnnee(): ?int {
         return $this->annee; 
    }
    public function setAnnee(int $annee): static {
         $this->annee = $annee; 
         return $this; 
    }

    public function getPrixParJour(): ?float { 
        return $this->prixParJour; 
    }
    public function setPrixParJour(float $prixParJour): static {
         $this->prixParJour = $prixParJour; 
         return $this; 
    }

    public function getLocalisation(): ?string {
         return $this->localisation; 
    }
    public function setLocalisation(string $localisation): static {
         $this->localisation = $localisation; 
         return $this; 
    }

    public function getDescription(): ?string { 
        return $this->description; 
    }
    public function setDescription(string $description): static {
         $this->description = $description; 
         return $this; 
    }

    public function isDisponible(): ?bool {
         return $this->disponible;
    }
    public function setDisponible(bool $disponible): static {
         $this->disponible = $disponible; 
         return $this; 
    }

    public function getImage(): ?string { 
        return $this->image; 
    }
    public function setImage(?string $image): static {
         $this->image = $image; 
         return $this; 
    }

    public function getImageFile(): ?File {
         return $this->imageFile; 
    }
    
    
    public function setImageFile(?File $imageFile = null): static
    {
        $this->imageFile = $imageFile;
    
        if ($imageFile !== null) {
            $this->updatedAt = new \DateTimeImmutable();
        }
    
        return $this;
    }
    #[ORM\OneToMany(mappedBy: 'voiture', targetEntity: Reservation::class, orphanRemoval: true)]
    private Collection $reservations;
    
    public function __construct()
    {
        $this->reservations = new ArrayCollection();
    }
    
    public function getReservations(): Collection
    {
        return $this->reservations;
    }
    
    public function addReservation(Reservation $reservation): static
    {
        if (!$this->reservations->contains($reservation)) {
            $this->reservations->add($reservation);
            $reservation->setVoiture($this);
        }
    
        return $this;
    }
    
    public function removeReservation(Reservation $reservation): static
    {
        if ($this->reservations->removeElement($reservation)) {
            if ($reservation->getVoiture() === $this) {
                $reservation->setVoiture(null);
            }
        }
    
        return $this;
    }
    public function getProprietaire(): ?Utilisateur { 
        return $this->proprietaire; 
    }
    public function setProprietaire(?Utilisateur $proprietaire): static { 
        $this->proprietaire = $proprietaire;
         return $this;
    }

    public function getUpdatedAt(): ?\DateTimeInterface { 
        return $this->updatedAt; 
    }
    public function setUpdatedAt(?\DateTimeInterface $updatedAt): static {
        $this->updatedAt = $updatedAt;
        return $this;
    }
}
