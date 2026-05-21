<?php

namespace App\Entity;

use App\Repository\SchoolRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=SchoolRepository::class)
 */
class School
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
     * @ORM\Column(type="string", length=800, nullable=true)
     */
    private $Address;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $Type;

    /**
     * @ORM\Column(type="string", length=500, nullable=true)
     */
    private $SchoolNumber;

    /**
     * @ORM\Column(type="date", nullable=true)
     */
    private $FoundationDate;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $Status;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $Active;

    /**
     * @ORM\OneToMany(targetEntity=Employee::class, mappedBy="School", fetch="EAGER")
     */
    private $Employees;

    /**
     * @ORM\OneToOne(targetEntity=Employee::class, cascade={"persist", "remove"})
     */
    private $EmployeeDirector;

    /**
     * @ORM\OneToMany(targetEntity=EmployeeTeacherSwap::class, mappedBy="SchoolOrigin")
     */
    private $EmployeeTeacherSwaps;

    /**
     * @ORM\OneToMany(targetEntity=EmployeeTeacherSwap::class, mappedBy="SchoolDestination")
     */
    private $EmployeeTeacherSwapsDestination;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $Cct;

    public function __construct()
    {
        $this->Employees = new ArrayCollection();
        $this->EmployeeTeacherSwaps = new ArrayCollection();
        $this->EmployeeTeacherSwapsDestination = new ArrayCollection();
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

    public function getAddress(): ?string
    {
        return $this->Address;
    }

    public function setAddress(?string $Address): self
    {
        $this->Address = $Address;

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

    public function getSchoolNumber(): ?string
    {
        return $this->SchoolNumber;
    }

    public function setSchoolNumber(?string $SchoolNumber): self
    {
        $this->SchoolNumber = $SchoolNumber;

        return $this;
    }

    public function getFoundationDate(): ?\DateTimeInterface
    {
        return $this->FoundationDate;
    }

    public function setFoundationDate(?\DateTimeInterface $FoundationDate): self
    {
        $this->FoundationDate = $FoundationDate;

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

    public function isActive(): ?bool
    {
        return $this->Active;
    }

    public function setActive(?bool $Active): self
    {
        $this->Active = $Active;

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
            $employee->setSchool($this);
        }

        return $this;
    }

    public function removeEmployee(Employee $employee): self
    {
        if ($this->Employees->removeElement($employee)) {
            // set the owning side to null (unless already changed)
            if ($employee->getSchool() === $this) {
                $employee->setSchool(null);
            }
        }

        return $this;
    }

    public function getEmployeeDirector(): ?Employee
    {
        return $this->EmployeeDirector;
    }

    public function setEmployeeDirector(?Employee $EmployeeDirector): self
    {
        $this->EmployeeDirector = $EmployeeDirector;

        return $this;
    }

    public function __toString()
    {
        return $this->getName();
    }

    /**
     * @return Collection<int, EmployeeTeacherSwap>
     */
    public function getEmployeeTeacherSwaps(): Collection
    {
        return $this->EmployeeTeacherSwaps;
    }

    public function addEmployeeTeacherSwap(EmployeeTeacherSwap $employeeTeacherSwap): self
    {
        if (!$this->EmployeeTeacherSwaps->contains($employeeTeacherSwap)) {
            $this->EmployeeTeacherSwaps[] = $employeeTeacherSwap;
            $employeeTeacherSwap->setSchoolOrigin($this);
        }

        return $this;
    }

    public function removeEmployeeTeacherSwap(EmployeeTeacherSwap $employeeTeacherSwap): self
    {
        if ($this->EmployeeTeacherSwaps->removeElement($employeeTeacherSwap)) {
            // set the owning side to null (unless already changed)
            if ($employeeTeacherSwap->getSchoolOrigin() === $this) {
                $employeeTeacherSwap->setSchoolOrigin(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, EmployeeTeacherSwap>
     */
    public function getEmployeeTeacherSwapsDestination(): Collection
    {
        return $this->EmployeeTeacherSwapsDestination;
    }

    public function addEmployeeTeacherSwapsDestination(EmployeeTeacherSwap $employeeTeacherSwapsDestination): self
    {
        if (!$this->EmployeeTeacherSwapsDestination->contains($employeeTeacherSwapsDestination)) {
            $this->EmployeeTeacherSwapsDestination[] = $employeeTeacherSwapsDestination;
            $employeeTeacherSwapsDestination->setSchoolDestination($this);
        }

        return $this;
    }

    public function removeEmployeeTeacherSwapsDestination(EmployeeTeacherSwap $employeeTeacherSwapsDestination): self
    {
        if ($this->EmployeeTeacherSwapsDestination->removeElement($employeeTeacherSwapsDestination)) {
            // set the owning side to null (unless already changed)
            if ($employeeTeacherSwapsDestination->getSchoolDestination() === $this) {
                $employeeTeacherSwapsDestination->setSchoolDestination(null);
            }
        }

        return $this;
    }

    public function getCct(): ?string
    {
        return $this->Cct;
    }

    public function setCct(string $Cct): self
    {
        $this->Cct = $Cct;

        return $this;
    }
}
