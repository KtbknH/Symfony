<?php

namespace App\Entity;

use App\Enum\Secteur;
use App\Repository\EtablissementRepository;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EtablissementRepository::class)]
class Etablissement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Assert\NotBlank(message: 'etablissement.nom.not_blank')]
    #[ORM\Column(type: "string", length: 255, nullable: true)]
    private ?string $nom = null;

    #[Assert\NotBlank(message: 'etablissement.nature.not_blank')]
    #[ORM\Column(type: "string", length: 255, nullable: true)]
    private ?string $nature = null;

    #[Assert\NotNull(message: 'etablissement.secteur.not_null')]
    #[Assert\Type(type: Secteur::class, message: 'etablissement.secteur.type')]
    #[ORM\Column(enumType: Secteur::class)]
    private ?Secteur $secteur = null;


    #[Assert\Range(
        notInRangeMessage: "etablissement.longitude.range",
        min: -180,
        max: 180,
    )]
    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 9, nullable: true)]
    private ?string $longitude = null;

    #[Assert\Range(
        notInRangeMessage: "etablissement.latitude.range",
        min: -90,
        max: 90,
    )]
    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 9, nullable: true)]
    private ?string $latitude = null;

    #[Assert\NotBlank(message: 'etablissement.adresse.not_blank')]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $adresse = null;

    #[Assert\NotBlank(message: 'etablissement.academie.not_blank')]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $departement = null;

    #[Assert\NotBlank(message: 'etablissement.region.not_blank')]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $region = null;

    #[Assert\NotBlank(message: 'etablissement.academie.not_blank')]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $academie = null;

    #[Assert\NotBlank(message: 'etablissement.commune.not_blank')]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $commune = null;

    #[Assert\NotBlank(message: 'etablissement.date_ouverture.not_blank')]
    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?DateTimeInterface $date_ouverture = null;

    #[Assert\NotBlank(message: 'etablissement.code_departement.not_blank')]
    #[ORM\Column(length: 255)]
    private ?string $code_departement = null;

    #[Assert\NotBlank(message: 'etablissement.code_academie.not_blank')]
    #[ORM\Column(length: 255)]
    private ?string $code_academie = null;

    #[Assert\NotBlank(message: 'etablissement.code_region.not_blank')]
    #[ORM\Column(length: 255)]
    private ?string $code_region = null;

    #[Assert\NotBlank(message: 'etablissement.code_commune.not_blank')]
    #[ORM\Column(length: 255)]
    private ?string $code_commune = null;

    #[Assert\NotBlank(message: 'etablissement.coordX.not_blank')]
    #[ORM\Column(nullable: true)]
    private ?float $coordX = null;

    #[Assert\NotBlank(message: 'etablissement.coordY.not_blank')]
    #[ORM\Column(nullable: true)]
    private ?float $coordY = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getNature(): ?string
    {
        return $this->nature;
    }

    public function setNature(?string $nature): static
    {
        $this->nature = $nature;

        return $this;
    }

    public function getSecteur(): ?Secteur
    {
        return $this->secteur;
    }

    public function setSecteur(Secteur $secteur): static
    {
        $this->secteur = $secteur;

        return $this;
    }

    public function getLongitude(): ?string
    {
        return $this->longitude;
    }

    public function setLongitude(?string $longitude): static
    {
        $this->longitude = $longitude;

        return $this;
    }

    public function getLatitude(): ?string
    {
        return $this->latitude;
    }

    public function setLatitude(?string $latitude): static
    {
        $this->latitude = $latitude;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(?string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    public function getDepartement(): ?string
    {
        return $this->departement;
    }

    public function setDepartement(?string $departement): static
    {
        $this->departement = $departement;

        return $this;
    }

    public function getRegion(): ?string
    {
        return $this->region;
    }

    public function setRegion(?string $region): static
    {
        $this->region = $region;

        return $this;
    }

    public function getAcademie(): ?string
    {
        return $this->academie;
    }

    public function setAcademie(?string $academie): static
    {
        $this->academie = $academie;

        return $this;
    }

    public function getCommune(): ?string
    {
        return $this->commune;
    }

    public function setCommune(?string $commune): static
    {
        $this->commune = $commune;

        return $this;
    }

    public function getDateOuverture(): ?DateTimeInterface
    {
        return $this->date_ouverture;
    }

    public function setDateOuverture(?DateTimeInterface $date_ouverture): static
    {
        $this->date_ouverture = $date_ouverture;

        return $this;
    }

    public function getCodeDepartement(): ?string
    {
        return $this->code_departement;
    }

    public function setCodeDepartement(string $code_departement): static
    {
        $this->code_departement = $code_departement;

        return $this;
    }

    public function getCodeAcademie(): ?string
    {
        return $this->code_academie;
    }

    public function setCodeAcademie(string $code_academie): static
    {
        $this->code_academie = $code_academie;

        return $this;
    }

    public function getCodeRegion(): ?string
    {
        return $this->code_region;
    }

    public function setCodeRegion(string $code_region): static
    {
        $this->code_region = $code_region;

        return $this;
    }

    public function getCodeCommune(): ?string
    {
        return $this->code_commune;
    }

    public function setCodeCommune(string $code_commune): static
    {
        $this->code_commune = $code_commune;

        return $this;
    }

    public function getCoordX(): ?float
    {
        return $this->coordX;
    }

    public function setCoordX(?float $coordX): static
    {
        $this->coordX = $coordX;

        return $this;
    }

    public function getCoordY(): ?float
    {
        return $this->coordY;
    }

    public function setCoordY(?float $coordY): static
    {
        $this->coordY = $coordY;

        return $this;
    }
}
