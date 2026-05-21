<?php

namespace App\Entity;

use App\Repository\EmployeeTeacherSwapRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=EmployeeTeacherSwapRepository::class)
 */
class EmployeeTeacherSwap
{
    /**
     * @ORM\Id
     * @ORM\Column(type="string", unique=true)
     * @ORM\GeneratedValue(strategy="CUSTOM")
     * @ORM\CustomIdGenerator(class="doctrine.uuid_generator")
     */
    private $id;

    /**
     * @ORM\Column(type="date")
     */
    private $RequestDate;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $Active;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $Status;

    /**
     * @ORM\Column(type="date", nullable=true)
     */
    private $DesiredStartDate;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $InvoiceNumber;

    /**
     * @ORM\ManyToOne(targetEntity=Employee::class, inversedBy="EmployeeTeacherSwaps")
     */
    private $Employee;

    /**
     * @ORM\ManyToOne(targetEntity=School::class, inversedBy="EmployeeTeacherSwaps")
     */
    private $SchoolOrigin;

    /**
     * @ORM\ManyToOne(targetEntity=School::class, inversedBy="EmployeeTeacherSwapsDestination")
     */
    private $SchoolDestination;

    /**
     * @ORM\OneToMany(targetEntity=EmployeeTeacherSwapCommentary::class, mappedBy="EmployeeTeacherSwap")
     */
    private $EmployeeTeacherSwapCommentaries;

    public function __construct()
    {
        $this->EmployeeTeacherSwapCommentaries = new ArrayCollection();
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getRequestDate(): ?\DateTimeInterface
    {
        return $this->RequestDate;
    }

    public function setRequestDate(\DateTimeInterface $RequestDate): self
    {
        $this->RequestDate = $RequestDate;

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

    public function getStatus(): ?string
    {
        return $this->Status;
    }

    public function setStatus(string $Status): self
    {
        $this->Status = $Status;

        return $this;
    }

    public function getDesiredStartDate(): ?\DateTimeInterface
    {
        return $this->DesiredStartDate;
    }

    public function setDesiredStartDate(?\DateTimeInterface $DesiredStartDate): self
    {
        $this->DesiredStartDate = $DesiredStartDate;

        return $this;
    }

    public function getInvoiceNumber(): ?string
    {
        return $this->InvoiceNumber;
    }

    public function setInvoiceNumber(?string $InvoiceNumber): self
    {
        $this->InvoiceNumber = $InvoiceNumber;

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

    public function getSchoolOrigin(): ?School
    {
        return $this->SchoolOrigin;
    }

    public function setSchoolOrigin(?School $SchoolOrigin): self
    {
        $this->SchoolOrigin = $SchoolOrigin;

        return $this;
    }

    public function getSchoolDestination(): ?School
    {
        return $this->SchoolDestination;
    }

    public function setSchoolDestination(?School $SchoolDestination): self
    {
        $this->SchoolDestination = $SchoolDestination;

        return $this;
    }

    /**
     * @return Collection<int, EmployeeTeacherSwapCommentary>
     */
    public function getEmployeeTeacherSwapCommentaries(): Collection
    {
        return $this->EmployeeTeacherSwapCommentaries;
    }

    public function addEmployeeTeacherSwapCommentary(EmployeeTeacherSwapCommentary $employeeTeacherSwapCommentary): self
    {
        if (!$this->EmployeeTeacherSwapCommentaries->contains($employeeTeacherSwapCommentary)) {
            $this->EmployeeTeacherSwapCommentaries[] = $employeeTeacherSwapCommentary;
            $employeeTeacherSwapCommentary->setEmployeeTeacherSwap($this);
        }

        return $this;
    }

    public function removeEmployeeTeacherSwapCommentary(EmployeeTeacherSwapCommentary $employeeTeacherSwapCommentary): self
    {
        if ($this->EmployeeTeacherSwapCommentaries->removeElement($employeeTeacherSwapCommentary)) {
            // set the owning side to null (unless already changed)
            if ($employeeTeacherSwapCommentary->getEmployeeTeacherSwap() === $this) {
                $employeeTeacherSwapCommentary->setEmployeeTeacherSwap(null);
            }
        }

        return $this;
    }
}
