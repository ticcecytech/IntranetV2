<?php

namespace App\Entity;

use App\Repository\ContractCatalogRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=ContractCatalogRepository::class)
 */
class ContractCatalog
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
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $Type;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $Status;

    /**
     * @ORM\ManyToMany(targetEntity=Employee::class, inversedBy="Contracts", fetch="EAGER")
     */
    private $Employees;

    /**
     * @ORM\Column(type="string", length=4294967292, nullable=true)
     */
    private $Content;

    /**
     * @ORM\OneToMany(targetEntity=Contracts::class, mappedBy="ContractCatalog")
     */
    private $Contracts;

    public function __construct()
    {
        $this->Employees = new ArrayCollection();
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

    public function setActive(?bool $Active): self
    {
        $this->Active = $Active;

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

    public function getStatus(): ?string
    {
        return $this->Status;
    }

    public function setStatus(?string $Status): self
    {
        $this->Status = $Status;

        return $this;
    }

    /**
     * @return Collection<int, Employee>
     */
    public function getEmployees(): Collection
    {
        return $this->Employees;
    }

    public function addEmployee(Employee $employee): self
    {
        if (!$this->Employees->contains($employee)) {
            $this->Employees[] = $employee;
        }

        return $this;
    }

    public function removeEmployee(Employee $employee): self
    {
        $this->Employees->removeElement($employee);

        return $this;
    }

    public function getContent(): ?string
    {
        return $this->Content;
    }

    public function setContent(?string $Content): self
    {
        $this->Content = $Content;

        return $this;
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
            $contract->setContractCatalog($this);
        }

        return $this;
    }

    public function removeContract(Contracts $contract): self
    {
        if ($this->Contracts->removeElement($contract)) {
            // set the owning side to null (unless already changed)
            if ($contract->getContractCatalog() === $this) {
                $contract->setContractCatalog(null);
            }
        }

        return $this;
    }

    public function __toString()
    {
        return $this->getName();
    }
}
