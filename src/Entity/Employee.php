<?php

namespace App\Entity;

use App\Repository\EmployeeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=EmployeeRepository::class)
 */
class Employee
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
     * @ORM\Column(type="string", length=255)
     */
    private $Lastname;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $Mlastname;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $EmployeeNumber;

    /**
     * @ORM\Column(type="date", nullable=true)
     */
    private $AdmissionDate;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $Curp;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $Active;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $Status;

    /**
     * @ORM\Column(type="date", nullable=true)
     */
    private $Birthdate;

    /**
     * @ORM\Column(type="string", length=800, nullable=true)
     */
    private $Address;

    /**
     * @ORM\OneToOne(targetEntity=User::class, inversedBy="Employee", cascade={"persist", "remove"}, fetch="EAGER")
     */

    private $User;

    /**
     * @ORM\ManyToOne(targetEntity=School::class, inversedBy="Employees", fetch="EAGER")
     */
    private $School;

    /**
     * @ORM\ManyToOne(targetEntity=Department::class, inversedBy="Employees", fetch="EAGER")
     */
    private $Department;

    /**
     * @ORM\ManyToOne(targetEntity=JobPosition::class, inversedBy="Employees", fetch="EAGER")
     */
    private $JobPosition;

    /**
     * @ORM\ManyToMany(targetEntity=ContractCatalog::class, mappedBy="Employees", fetch="EAGER")
     */
    private $ContractsCatalog;

    /**
     * @ORM\OneToMany(targetEntity=Contracts::class, mappedBy="Employee")
     */
    private $Contracts;

    /**
     * @ORM\Column(type="string", length=800, nullable=true)
     */
    private $AddressStreet;

    /**
     * @ORM\Column(type="string", length=800, nullable=true)
     */
    private $AddressDivision;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $AddressNumber;

    /**
     * @ORM\Column(type="string", length=800, nullable=true)
     */
    private $AddressZipCode;

    /**
     * @ORM\Column(type="string", length=800, nullable=true)
     */
    private $City;

    /**
     * @ORM\Column(type="string", length=800, nullable=true)
     */
    private $Nationality;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $MaritalStatus;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $Rfc;

    /**
     * @ORM\Column(type="string", length=800, nullable=true)
     */
    private $Scholarship;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $Phone;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $Cellphone;

    /**
     * @ORM\Column(type="string", length=500, nullable=true)
     */
    private $Schedule;

    /**
     * @ORM\OneToMany(targetEntity=EmployeeTeacherSwap::class, mappedBy="Employee")
     */
    private $EmployeeTeacherSwaps;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $PersonalEmail;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $InstitutionalEmail;

    /**
     * @ORM\Column(type="blob", nullable=true)
     */
    private $Photograph;

    public function __construct()
    {
        $this->ContractsCatalog = new ArrayCollection();
        $this->Contracts = new ArrayCollection();
        $this->EmployeeTeacherSwaps = new ArrayCollection();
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

    public function getLastname(): ?string
    {
        return $this->Lastname;
    }

    public function setLastname(string $Lastname): self
    {
        $this->Lastname = $Lastname;

        return $this;
    }

    public function getMlastname(): ?string
    {
        return $this->Mlastname;
    }

    public function setMlastname(?string $Mlastname): self
    {
        $this->Mlastname = $Mlastname;

        return $this;
    }

    public function getEmployeeNumber(): ?string
    {
        return $this->EmployeeNumber;
    }

    public function setEmployeeNumber(string $EmployeeNumber): self
    {
        $this->EmployeeNumber = $EmployeeNumber;

        return $this;
    }

    public function getAdmissionDate(): ?\DateTimeInterface
    {
        return $this->AdmissionDate;
    }

    public function setAdmissionDate(?\DateTimeInterface $AdmissionDate): self
    {
        $this->AdmissionDate = $AdmissionDate;

        return $this;
    }

    public function getCurp(): ?string
    {
        return $this->Curp;
    }

    public function setCurp(string $Curp): self
    {
        $this->Curp = $Curp;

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

    public function setStatus(?string $Status): self
    {
        $this->Status = $Status;

        return $this;
    }

    public function getBirthdate(): ?\DateTimeInterface
    {
        return $this->Birthdate;
    }

    public function setBirthdate(?\DateTimeInterface $Birthdate): self
    {
        $this->Birthdate = $Birthdate;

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

    public function getUser(): ?User
    {
        return $this->User;
    }

    public function setUser(?User $User): self
    {
        $this->User = $User;

        return $this;
    }

    public function getSchool(): ?School
    {
        return $this->School;
    }

    public function setSchool(?School $School): self
    {
        $this->School = $School;

        return $this;
    }

    public function getDepartment(): ?Department
    {
        return $this->Department;
    }

    public function setDepartment(?Department $Department): self
    {
        $this->Department = $Department;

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

    public function __toString()
    {
        return $this->getEmployeeNumber() . " - " . $this->getName() . " " . $this->getLastname() . " " . $this->getMlastname();
    }

    /**
     * @return Collection<int, ContractCatalog>
     */
    public function getContractsCatalog(): Collection
    {
        return $this->ContractsCatalog;
    }

    public function addContractsCatalog(ContractCatalog $contractCatalog): self
    {
        if (!$this->ContractsCatalog->contains($contractCatalog)) {
            $this->ContractsCatalog[] = $contractCatalog;
            $contractCatalog->addEmployee($this);
        }

        return $this;
    }

    public function removeContractsCatalog(ContractCatalog $contractCatalog): self
    {
        if ($this->ContractsCatalog->removeElement($contractCatalog)) {
            $contractCatalog->removeEmployee($this);
        }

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
            $contract->setEmployee($this);
        }

        return $this;
    }

    public function removeContract(Contracts $contract): self
    {
        if ($this->Contracts->removeElement($contract)) {
            // set the owning side to null (unless already changed)
            if ($contract->getEmployee() === $this) {
                $contract->setEmployee(null);
            }
        }

        return $this;
    }

    public function getAddressStreet(): ?string
    {
        return $this->AddressStreet;
    }

    public function setAddressStreet(?string $AddressStreet): self
    {
        $this->AddressStreet = $AddressStreet;

        return $this;
    }

    public function getAddressDivision(): ?string
    {
        return $this->AddressDivision;
    }

    public function setAddressDivision(?string $AddressDivision): self
    {
        $this->AddressDivision = $AddressDivision;

        return $this;
    }

    public function getAddressNumber(): ?string
    {
        return $this->AddressNumber;
    }

    public function setAddressNumber(?string $AddressNumber): self
    {
        $this->AddressNumber = $AddressNumber;

        return $this;
    }

    public function getAddressZipCode(): ?string
    {
        return $this->AddressZipCode;
    }

    public function setAddressZipCode(?string $AddressZipCode): self
    {
        $this->AddressZipCode = $AddressZipCode;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->City;
    }

    public function setCity(?string $City): self
    {
        $this->City = $City;

        return $this;
    }

    public function getNationality(): ?string
    {
        return $this->Nationality;
    }

    public function setNationality(?string $Nationality): self
    {
        $this->Nationality = $Nationality;

        return $this;
    }

    public function getMaritalStatus(): ?string
    {
        return $this->MaritalStatus;
    }

    public function setMaritalStatus(?string $MaritalStatus): self
    {
        $this->MaritalStatus = $MaritalStatus;

        return $this;
    }

    public function getRfc(): ?string
    {
        return $this->Rfc;
    }

    public function setRfc(?string $Rfc): self
    {
        $this->Rfc = $Rfc;

        return $this;
    }

    public function getScholarship(): ?string
    {
        return $this->Scholarship;
    }

    public function setScholarship(?string $Scholarship): self
    {
        $this->Scholarship = $Scholarship;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->Phone;
    }

    public function setPhone(?string $Phone): self
    {
        $this->Phone = $Phone;

        return $this;
    }

    public function getCellphone(): ?string
    {
        return $this->Cellphone;
    }

    public function setCellphone(?string $Cellphone): self
    {
        $this->Cellphone = $Cellphone;

        return $this;
    }

    public function getSchedule(): ?string
    {
        return $this->Schedule;
    }

    public function setSchedule(?string $Schedule): self
    {
        $this->Schedule = $Schedule;

        return $this;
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
            $employeeTeacherSwap->setEmployee($this);
        }

        return $this;
    }

    public function removeEmployeeTeacherSwap(EmployeeTeacherSwap $employeeTeacherSwap): self
    {
        if ($this->EmployeeTeacherSwaps->removeElement($employeeTeacherSwap)) {
            // set the owning side to null (unless already changed)
            if ($employeeTeacherSwap->getEmployee() === $this) {
                $employeeTeacherSwap->setEmployee(null);
            }
        }

        return $this;
    }

    public function getPersonalEmail(): ?string
    {
        return $this->PersonalEmail;
    }

    public function setPersonalEmail(?string $PersonalEmail): self
    {
        $this->PersonalEmail = $PersonalEmail;

        return $this;
    }

    public function getInstitutionalEmail(): ?string
    {
        return $this->InstitutionalEmail;
    }

    public function setInstitutionalEmail(?string $InstitutionalEmail): self
    {
        $this->InstitutionalEmail = $InstitutionalEmail;

        return $this;
    }

    public function getPhotograph()
    {
        return $this->Photograph;
    }

    public function setPhotograph($Photograph): self
    {
        $this->Photograph = $Photograph;

        return $this;
    }

}
