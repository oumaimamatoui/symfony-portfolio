<?php


namespace App\Entity;

use App\Repository\ExperienceRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert; // Optional: If you add validation

#[ORM\Entity(repositoryClass: ExperienceRepository::class)]
class Experience
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le titre ne peut pas être vide.")]
    private ?string $title = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le nom de l'entreprise ne peut pas être vide.")]
    private ?string $company = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)] // Using DATE_MUTABLE, so entity expects DateTime
    #[Assert\NotNull(message: "La date de début est requise.")]
    #[Assert\Type(\DateTimeInterface::class)]
    private ?\DateTimeInterface $startdate = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)] // <<< MADE NULLABLE
    #[Assert\Type(\DateTimeInterface::class)]
    private ?\DateTimeInterface $endate = null; // <<< ALLOWS NULL

    #[ORM\Column(type: Types::TEXT, nullable: true)] // <<< CORRECTED: Single declaration, nullable: true
    private ?string $description = null; // <<< Property allows null

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): static // Allow null for initial form state
    {
        $this->title = $title;
        return $this;
    }

    public function getCompany(): ?string
    {
        return $this->company;
    }

    public function setCompany(?string $company): static // Allow null for initial form state
    {
        $this->company = $company;
        return $this;
    }

    public function getStartdate(): ?\DateTimeInterface
    {
        return $this->startdate;
    }

    public function setStartdate(?\DateTimeInterface $startdate): static // Allow null for initial form state
    {
        $this->startdate = $startdate;
        return $this;
    }

    public function getEndate(): ?\DateTimeInterface
    {
        return $this->endate;
    }

    public function setEndate(?\DateTimeInterface $endate): static // <<< ALLOWS NULL
    {
        $this->endate = $endate;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static // <<< ALLOWS NULL
    {
        $this->description = $description;
        return $this;
    }
}