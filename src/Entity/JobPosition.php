<?php

namespace App\Entity;

use App\Repository\JobPositionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=JobPositionRepository::class)
 */
class JobPosition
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
     * @ORM\OneToMany(targetEntity=Employee::class, mappedBy="JobPosition", fetch="EAGER")
     */
    private $Employees;

    /**
     * @ORM\ManyToOne(targetEntity=JobPosition::class, inversedBy="JobPositionDependencies")
     */
    private $JobPositionDepends;

    /**
     * @ORM\OneToMany(targetEntity=JobPosition::class, mappedBy="JobPositionDepends")
     */
    private $JobPositionDependencies;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $Type;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $EconomicZone;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $SalaryLevel;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $NumberOfStalls;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $Hours;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $Salary;

    /**
     * @ORM\Column(type="string", length=500, nullable=true)
     */
    private $SalaryLetter;

    /**
     * @ORM\OneToMany(targetEntity=EmployeeTeacherPosition::class, mappedBy="JobPosition")
     */
    private $EmployeeTeacherPositions;

    /**
     * @ORM\OneToMany(targetEntity=EmployeeTeacherHourCategory::class, mappedBy="JobPosition")
     */
    private $EmployeeTeacherHourCategories;

    public function __construct()
    {
        $this->Employees = new ArrayCollection();
        $this->JobPositionDependencies = new ArrayCollection();
        $this->EmployeeTeacherPositions = new ArrayCollection();
        $this->EmployeeTeacherHourCategories = new ArrayCollection();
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
            $employee->setJobPosition($this);
        }

        return $this;
    }

    public function removeEmployee(Employee $employee): self
    {
        if ($this->Employees->removeElement($employee)) {
            // set the owning side to null (unless already changed)
            if ($employee->getJobPosition() === $this) {
                $employee->setJobPosition(null);
            }
        }

        return $this;
    }

    public function getJobPositionDepends(): ?self
    {
        return $this->JobPositionDepends;
    }

    public function setJobPositionDepends(?self $JobPositionDepends): self
    {
        $this->JobPositionDepends = $JobPositionDepends;

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getJobPositionDependencies(): Collection
    {
        return $this->JobPositionDependencies;
    }

    public function addJobPositionDependency(self $jobPositionDependency): self
    {
        if (!$this->JobPositionDependencies->contains($jobPositionDependency)) {
            $this->JobPositionDependencies[] = $jobPositionDependency;
            $jobPositionDependency->setJobPositionDepends($this);
        }

        return $this;
    }

    public function removeJobPositionDependency(self $jobPositionDependency): self
    {
        if ($this->JobPositionDependencies->removeElement($jobPositionDependency)) {
            // set the owning side to null (unless already changed)
            if ($jobPositionDependency->getJobPositionDepends() === $this) {
                $jobPositionDependency->setJobPositionDepends(null);
            }
        }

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

    public function getEconomicZone(): ?string
    {
        return $this->EconomicZone;
    }

    public function setEconomicZone(?string $EconomicZone): self
    {
        $this->EconomicZone = $EconomicZone;

        return $this;
    }

    public function getSalaryLevel(): ?string
    {
        return $this->SalaryLevel;
    }

    public function setSalaryLevel(?string $SalaryLevel): self
    {
        $this->SalaryLevel = $SalaryLevel;

        return $this;
    }

    public function getNumberOfStalls(): ?int
    {
        return $this->NumberOfStalls;
    }

    public function setNumberOfStalls(?int $NumberOfStalls): self
    {
        $this->NumberOfStalls = $NumberOfStalls;

        return $this;
    }

    public function getHours(): ?int
    {
        return $this->Hours;
    }

    public function setHours(?int $Hours): self
    {
        $this->Hours = $Hours;

        return $this;
    }

    public function getSalary(): ?string
    {
        if (null === $this->Salary || '' === $this->Salary) {
            return 0;
        }

        return $this->Salary;
    }

    public function setSalary(?string $Salary): self
    {
        $this->Salary = $Salary;

        return $this;
    }

    public function getSalaryLetter(): ?string
    {
        return $this->SalaryLetter;
    }

    public function setSalaryLetter(?string $SalaryLetter): self
    {
        $this->SalaryLetter = $SalaryLetter;

        return $this;
    }

    /**
     * @return Collection<int, EmployeeTeacherPosition>
     */
    public function getEmployeeTeacherPositions(): Collection
    {
        return $this->EmployeeTeacherPositions;
    }

    public function addEmployeeTeacherPosition(EmployeeTeacherPosition $employeeTeacherPosition): self
    {
        if (!$this->EmployeeTeacherPositions->contains($employeeTeacherPosition)) {
            $this->EmployeeTeacherPositions[] = $employeeTeacherPosition;
            $employeeTeacherPosition->setJobPosition($this);
        }

        return $this;
    }

    public function removeEmployeeTeacherPosition(EmployeeTeacherPosition $employeeTeacherPosition): self
    {
        if ($this->EmployeeTeacherPositions->removeElement($employeeTeacherPosition)) {
            // set the owning side to null (unless already changed)
            if ($employeeTeacherPosition->getJobPosition() === $this) {
                $employeeTeacherPosition->setJobPosition(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, EmployeeTeacherHourCategory>
     */
    public function getEmployeeTeacherHourCategories(): Collection
    {
        return $this->EmployeeTeacherHourCategories;
    }

    public function addEmployeeTeacherHourCategory(EmployeeTeacherHourCategory $employeeTeacherHourCategory): self
    {
        if (!$this->EmployeeTeacherHourCategories->contains($employeeTeacherHourCategory)) {
            $this->EmployeeTeacherHourCategories[] = $employeeTeacherHourCategory;
            $employeeTeacherHourCategory->setJobPosition($this);
        }

        return $this;
    }

    public function removeEmployeeTeacherHourCategory(EmployeeTeacherHourCategory $employeeTeacherHourCategory): self
    {
        if ($this->EmployeeTeacherHourCategories->removeElement($employeeTeacherHourCategory)) {
            // set the owning side to null (unless already changed)
            if ($employeeTeacherHourCategory->getJobPosition() === $this) {
                $employeeTeacherHourCategory->setJobPosition(null);
            }
        }

        return $this;
    }
}
