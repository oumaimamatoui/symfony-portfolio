<?php
// src/Entity/Certificat.php
namespace App\Entity;

use App\Repository\CertificatRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CertificatRepository::class)]
class Certificat
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    // Expects DateTimeImmutable
    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dateObtention = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;
        return $this;
    }

    // Getter returns DateTimeImmutable
    public function getDateObtention(): ?\DateTimeImmutable
    {
        return $this->dateObtention;
    }

    // Setter expects DateTimeImmutable
    public function setDateObtention(?\DateTimeImmutable $dateObtention): static
    {
        $this->dateObtention = $dateObtention;
        return $this;
    }
}