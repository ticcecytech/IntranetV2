<?php

namespace App\Entity;

use App\Repository\PersonPropertiesCatalogRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=PersonPropertiesCatalogRepository::class)
 */
class PersonPropertiesCatalog
{
    /**
     * @ORM\Id
     * @ORM\Column(type="string", unique=true)
     * @ORM\GeneratedValue(strategy="CUSTOM")
     * @ORM\CustomIdGenerator(class="doctrine.uuid_generator")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $Name;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $Active;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $PropertyKey;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $PropertyKeyName;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->Name;
    }

    public function setName(string $Name): self
    {
        $this->Name = $Name;

        return $this;
    }

    public function isActive(): ?bool
    {
        return $this->Active;
    }

    public function setActive(?bool $Active): self
    {
        $this->Active = $Active;

        return $this;
    }

    public function getPropertyKey(): ?string
    {
        return $this->PropertyKey;
    }

    public function setPropertyKey(string $PropertyKey): self
    {
        $this->PropertyKey = $PropertyKey;

        return $this;
    }

    public function getPropertyKeyName(): ?string
    {
        return $this->PropertyKeyName;
    }

    public function setPropertyKeyName(string $PropertyKeyName): self
    {
        $this->PropertyKeyName = $PropertyKeyName;

        return $this;
    }
}
