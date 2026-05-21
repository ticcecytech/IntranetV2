<?php

namespace App\Entity;

use App\Repository\EmployeeTeacherDisciplinaryFieldRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=EmployeeTeacherDisciplinaryFieldRepository::class)
 */
class EmployeeTeacherDisciplinaryField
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
     * @ORM\Column(type="boolean")
     */
    private $Active;

    /**
     * @ORM\OneToMany(targetEntity=Contracts::class, mappedBy="TeacherDisciplinaryField")
     */
    private $Contracts;

    public function __construct()
    {
        $this->Contracts = new ArrayCollection();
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

    public function isActive(): ?bool
    {
        return $this->Active;
    }

    public function setActive(bool $Active): self
    {
        $this->Active = $Active;

        return $this;
    }

    public function __toString()
    {
        return $this->getName();
    }

    /**
     * @return Collection<int, Contracts>
     */
    public function getContracts(): Collection
    {
        return $this->Contracts;
    }

    public function addContract(Contracts $contract): self
    {
        if (!$this->Contracts->contains($contract)) {
            $this->Contracts[] = $contract;
            $contract->setTeacherDisciplinaryField($this);
        }

        return $this;
    }

    public function removeContract(Contracts $contract): self
    {
        if ($this->Contracts->removeElement($contract)) {
            // set the owning side to null (unless already changed)
            if ($contract->getTeacherDisciplinaryField() === $this) {
                $contract->setTeacherDisciplinaryField(null);
            }
        }

        return $this;
    }
}
