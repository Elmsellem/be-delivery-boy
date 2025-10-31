<?php

namespace App\Entity;

use App\Repository\DeliveryBoyRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DeliveryBoyRepository::class)]
class DeliveryBoy
{
    public const ACTIVE = 'active';
    public const INACTIVE = 'inactive';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $firstName = null;

    #[ORM\Column(length: 255)]
    private ?string $LastName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column(length: 255)]
    private ?string $status = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    private ?string $emailInput = null;

    private ?string $plainPasswordInput = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->LastName;
    }

    public function setLastName(string $LastName): static
    {
        $this->LastName = $LastName;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getEmailInput(): ?string
    {
        return $this->emailInput ?? $this->user?->getEmail();
    }

    public function setEmailInput(?string $email): self
    {
        $this->emailInput = $email;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->user?->getEmail();
    }

    public function getPlainPasswordInput(): ?string
    {
        return $this->plainPasswordInput;
    }

    public function setPlainPasswordInput(?string $plainPasswordInput): self
    {
        $this->plainPasswordInput = $plainPasswordInput;

        return $this;
    }
}
