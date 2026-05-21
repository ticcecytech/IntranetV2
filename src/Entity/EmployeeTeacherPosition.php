<?php

namespace App\Entity;

use App\Repository\EmployeeTeacherPositionRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=EmployeeTeacherPositionRepository::class)
 */
class EmployeeTeacherPosition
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
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $Type;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $Active;

    /**
     * @ORM\ManyToOne(targetEntity=JobPosition::class, inversedBy="EmployeeTeacherPositions")
     */
    private $JobPosition;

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

    public function getType(): ?string
    {
        return $this->Type;
    }

    public function setType(?string $Type): self
    {
        $this->Type = $Type;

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

    public function __toString()
    {
        return $this->getName();
    }

    public function getJobPosition(): ?JobPosition
    {
        return $this->JobPosition;
    }

    public function setJobPosition(?JobPosition $JobPosition): self
    {
        $this->JobPosition = $JobPosition;

        return $this;
    }
}
