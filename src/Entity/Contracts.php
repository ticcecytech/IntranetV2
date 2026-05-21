<?php

namespace App\Entity;

use App\Repository\ContractsRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=ContractsRepository::class)
 */
class Contracts
{
    /**
     * @ORM\Id
     * @ORM\Column(type="string", unique=true)
     * @ORM\GeneratedValue(strategy="CUSTOM")
     * @ORM\CustomIdGenerator(class="doctrine.uuid_generator")
     */
    private $id;

    /**
     * @ORM\Column(type="datetime")
     */
    private $StartDate;

    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $EndDate;

    /**
     * @ORM\Column(type="array", nullable=true)
     */
    private $Signers = [];

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $Status;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $Active;

    /**
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="Contracts")
     */
    private $CurrentSigner;

    /**
     * @ORM\ManyToOne(targetEntity=Employee::class, inversedBy="Contracts")
     */
    private $Employee;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $isProcessed;

    /**
     * @ORM\ManyToOne(targetEntity=ContractCatalog::class, inversedBy="Contracts")
     */
    private $ContractCatalog;

    /**
     * @ORM\OneToMany(targetEntity=ContractCommentary::class, mappedBy="Contract")
     */
    private $ContractCommentaries;

    /**
     * @ORM\Column(type="date", nullable=true)
     */
    private $DeterminatedContractStartDate;

    /**
     * @ORM\Column(type="date", nullable=true)
     */
    private $DeterminatedContractEndDate;

    /**
     * @ORM\Column(type="array", nullable=true)
     */
    private $TeacherPositions = [];

    /**
     * @ORM\ManyToOne(targetEntity=EmployeeTeacherDisciplinaryField::class, inversedBy="Contracts")
     */
    private $TeacherDisciplinaryField;

    /**
     * @ORM\Column(type="string", nullable=true)
     */
    private $Duration;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $HoursSummation;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $EmployeeSalary;

    /**
     * @ORM\Column(type="string", length=800, nullable=true)
     */
    private $EmployeeSalaryLetter;

    public function __construct()
    {
        $this->ContractCommentaries = new ArrayCollection();
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getStartDate(): ?\DateTimeInterface
    {
        return $this->StartDate;
    }

    public function setStartDate(\DateTimeInterface $StartDate): self
    {
        $this->StartDate = $StartDate;

        return $this;
    }

    public function getEndDate(): ?\DateTimeInterface
    {
        return $this->EndDate;
    }

    public function setEndDate(\DateTimeInterface $EndDate): self
    {
        $this->EndDate = $EndDate;

        return $this;
    }

    public function getSigners(): ?array
    {
        return $this->Signers;
    }

    public function setSigners(?array $Signers): self
    {
        $this->Signers = $Signers;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->Status;
    }

    public function setStatus(string $Status): self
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

    public function getCurrentSigner(): ?User
    {
        return $this->CurrentSigner;
    }

    public function setCurrentSigner(?User $CurrentSigner): self
    {
        $this->CurrentSigner = $CurrentSigner;

        return $this;
    }

    public function getEmployee(): ?Employee
    {
        return $this->Employee;
    }

    public function setEmployee(?Employee $Employee): self
    {
        $this->Employee = $Employee;

        return $this;
    }

    public function isIsProcessed(): ?bool
    {
        return $this->isProcessed;
    }

    public function setIsProcessed(?bool $isProcessed): self
    {
        $this->isProcessed = $isProcessed;

        return $this;
    }

    public function getContractCatalog(): ?ContractCatalog
    {
        return $this->ContractCatalog;
    }

    public function setContractCatalog(?ContractCatalog $ContractCatalog): self
    {
        $this->ContractCatalog = $ContractCatalog;

        return $this;
    }

    /**
     * @return Collection<int, ContractCommentary>
     */
    public function getContractCommentaries(): Collection
    {
        return $this->ContractCommentaries;
    }

    public function addContractCommentary(ContractCommentary $contractCommentary): self
    {
        if (!$this->ContractCommentaries->contains($contractCommentary)) {
            $this->ContractCommentaries[] = $contractCommentary;
            $contractCommentary->setContract($this);
        }

        return $this;
    }

    public function removeContractCommentary(ContractCommentary $contractCommentary): self
    {
        if ($this->ContractCommentaries->removeElement($contractCommentary)) {
            // set the owning side to null (unless already changed)
            if ($contractCommentary->getContract() === $this) {
                $contractCommentary->setContract(null);
            }
        }

        return $this;
    }

    public function getDeterminatedContractStartDate(): ?\DateTimeInterface
    {
        return $this->DeterminatedContractStartDate;
    }

    public function setDeterminatedContractStartDate(?\DateTimeInterface $DeterminatedContractStartDate): self
    {
        $this->DeterminatedContractStartDate = $DeterminatedContractStartDate;

        return $this;
    }

    public function getDeterminatedContractEndDate(): ?\DateTimeInterface
    {
        return $this->DeterminatedContractEndDate;
    }

    public function setDeterminatedContractEndDate(?\DateTimeInterface $DeterminatedContractEndDate): self
    {
        $this->DeterminatedContractEndDate = $DeterminatedContractEndDate;

        return $this;
    }

    public function getTeacherPositions(): ?array
    {
        return $this->TeacherPositions;
    }

    public function setTeacherPositions(?array $TeacherPositions): self
    {
        $this->TeacherPositions = $TeacherPositions;

        return $this;
    }

    public function getTeacherDisciplinaryField(): ?EmployeeTeacherDisciplinaryField
    {
        return $this->TeacherDisciplinaryField;
    }

    public function setTeacherDisciplinaryField(?EmployeeTeacherDisciplinaryField $TeacherDisciplinaryField): self
    {
        $this->TeacherDisciplinaryField = $TeacherDisciplinaryField;

        return $this;
    }

    public function getDuration(): ?string
    {
        return $this->Duration;
    }

    public function setDuration(?string $Duration): self
    {
        $this->Duration = $Duration;

        return $this;
    }

    public function getHoursSummation(): ?int
    {
        return $this->HoursSummation;
    }

    public function setHoursSummation(?int $HoursSummation): self
    {
        $this->HoursSummation = $HoursSummation;

        return $this;
    }

    public function getEmployeeSalary(): ?float
    {
        return $this->EmployeeSalary;
    }

    public function setEmployeeSalary(?float $EmployeeSalary): self
    {
        $this->EmployeeSalary = $EmployeeSalary;

        return $this;
    }

    public function getEmployeeSalaryLetter(): ?string
    {
        return $this->EmployeeSalaryLetter;
    }

    public function setEmployeeSalaryLetter(?string $EmployeeSalaryLetter): self
    {
        $this->EmployeeSalaryLetter = $EmployeeSalaryLetter;

        return $this;
    }
}
