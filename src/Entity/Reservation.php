<?php

namespace App\Entity;

use App\Enum\StatutReservation;
use App\Repository\ReservationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ReservationRepository::class)]
class Reservation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'reservation')]
    private ?SoireeJeu $soireeJeu = null;

    #[ORM\ManyToOne(inversedBy: 'reservation')]
    private ?Utilisateur $utilisateur = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable:false)]
    private ?\DateTimeImmutable $dateReservation = null;

    #[ORM\Column(enumType: StatutReservation::class)]
    private ?StatutReservation $StatutReservation = null;

    #[ORM\ManyToOne(inversedBy: 'reservations')]
    private ?SoireeJeu $soireeReservation = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSoireeJeu(): ?SoireeJeu
    {
        return $this->soireeJeu;
    }

    public function setSoireeJeu(?SoireeJeu $soireeJeu): static
    {
        $this->soireeJeu = $soireeJeu;

        return $this;
    }

    public function getUtilisateur(): ?Utilisateur
    {
        return $this->utilisateur;
    }

    public function setUtilisateur(?Utilisateur $utilisateur): static
    {
        $this->utilisateur = $utilisateur;

        return $this;
    }

    public function getDateReservation(): ?\DateTime
    {
        return $this->dateReservation;
    }

    public function setDateReservation(\DateTimeImmutable $dateReservation): static
    {
        $this->dateReservation = $dateReservation;

        return $this;
    }

    public function getStatutReservation(): ?StatutReservation
    {
        return $this->StatutReservation;
    }

    public function setStatutReservation(StatutReservation $StatutReservation): static
    {
        $this->StatutReservation = $StatutReservation;

        return $this;
    }

    public function getSoireeReservation(): ?SoireeJeu
    {
        return $this->soireeReservation;
    }

    public function setSoireeReservation(?SoireeJeu $soireeReservation): static
    {
        $this->soireeReservation = $soireeReservation;

        return $this;
    }
}
