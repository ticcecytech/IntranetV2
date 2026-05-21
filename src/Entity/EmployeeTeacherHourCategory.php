<?php

namespace App\Entity;

use App\Repository\EmployeeTeacherHourCategoryRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=EmployeeTeacherHourCategoryRepository::class)
 */
class EmployeeTeacherHourCategory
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
     * @ORM\Column(type="float")
     */
    private $HourlyWage;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $Active;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $Type;

    /**
     * @ORM\ManyToOne(targetEntity=JobPosition::class, inversedBy="EmployeeTeacherHourCategories")
     */
    private $JobPosition;

    public function __construct()
    {
        $this->EmployeeTeacherPositions = new ArrayCollection();
    }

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

    public function getHourlyWage(): ?float
    {
        return $this->HourlyWage;
    }

    public function setHourlyWage(float $HourlyWage): self
    {
        $this->HourlyWage = $HourlyWage;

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

    public function getType(): ?string
    {
        return $this->Type;
    }

    public function setType(string $Type): self
    {
        $this->Type = $Type;

        return $this;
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
