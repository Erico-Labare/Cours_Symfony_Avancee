<?php

namespace App\Entity;

use App\Repository\ManifestationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ManifestationRepository::class)]
class Manifestation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private string $name = '';

    #[ORM\Column(type: 'text')]
    private string $description = '';

    #[ORM\Column]
    private ?\DateTimeImmutable $date = null;

    /**
     * @var Collection<int, Slogan>
     */
    #[ORM\ManyToMany(targetEntity: Slogan::class, inversedBy: 'manifestations')]
    private Collection $slogans;

    public function __construct()
    {
        $this->slogans = new ArrayCollection();
        $this->date = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getDate(): ?\DateTimeImmutable
    {
        return $this->date;
    }

    public function setDate(\DateTimeInterface $date): static
    {
        $this->date = \DateTimeImmutable::createFromInterface($date);

        return $this;
    }

    /**
     * @return Collection<int, Slogan>
     */
    public function getSlogans(): Collection
    {
        return $this->slogans;
    }

    public function addSlogan(Slogan $slogan): static
    {
        if (!$this->slogans->contains($slogan)) {
            $this->slogans->add($slogan);
            $slogan->addManifestation($this);
        }

        return $this;
    }

    public function removeSlogan(Slogan $slogan): static
    {
        if ($this->slogans->removeElement($slogan)) {
            $slogan->removeManifestation($this);
        }

        return $this;
    }
}

