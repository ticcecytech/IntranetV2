<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * @ORM\Entity(repositoryClass=UserRepository::class)
 * @ORM\Table(name="`user`")
 * @UniqueEntity(fields={"email"}, message="El email ingresado ya ha sido registrado anteriormente, no es necesario registrarse dos veces.")
 */
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    /**
     * @ORM\Id
     * @ORM\Column(type="string", unique=true)
     * @ORM\GeneratedValue(strategy="CUSTOM")
     * @ORM\CustomIdGenerator(class="doctrine.uuid_generator")
     */
    private $id;

    /**
     * @Assert\Regex(
     *     pattern     = "[a-zA-Z0-9_.-]",
     *     htmlPattern = "[a-zA-Z0-9_.-]+@(([a-zA-Z0-9-]\.)?[a-zA-Z]\.)?cecytechihuahua\.edu\.mx$",
     *     match=false,
     *     message="Es necesario utlizar su cuenta institucional"
     * )
     * @ORM\Column(type="string", length=180, unique=true)
     */
    private $email;

    /**
     * @ORM\Column(type="json")
     */
    private $roles = [];

    /**
     * @var string The hashed password
     * @ORM\Column(type="string")
     */
    private $password;

    /**
     * @ORM\Column(type="boolean")
     */
    private $isVerified = false;

    /**
     * @ORM\ManyToMany(targetEntity=Profile::class, inversedBy="Users")
     */
    private $Profiles;

    /**
     * @ORM\OneToOne(targetEntity=Employee::class, mappedBy="User", cascade={"persist", "remove"}, fetch="EAGER")
     */
    private $Employee;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $SignatureDocument;

    /**
     * @ORM\OneToMany(targetEntity=Contracts::class, mappedBy="CurrentSigner")
     */
    private $Contracts;

    /**
     * @ORM\OneToMany(targetEntity=ContractCommentary::class, mappedBy="User")
     */
    private $ContractCommentaries;

    /**
     * @ORM\ManyToMany(targetEntity=SignersCategory::class, mappedBy="Users")
     */
    private $SignersCategories;

    /**
     * @ORM\OneToMany(targetEntity=EmployeeTeacherSwapCommentary::class, mappedBy="User")
     */
    private $EmployeeTeacherSwapCommentaries;

    /**
     * @ORM\OneToMany(targetEntity=Newspaper::class, mappedBy="User")
     */
    private $Newspapers;

    public function __construct()
    {
        $this->Profiles = new ArrayCollection();
        $this->Contracts = new ArrayCollection();
        $this->ContractCommentaries = new ArrayCollection();
        $this->SignersCategories = new ArrayCollection();
        $this->EmployeeTeacherSwapCommentaries = new ArrayCollection();
        $this->Newspapers = new ArrayCollection();
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * @deprecated since Symfony 5.3, use getUserIdentifier instead
     */
    public function getUsername(): string
    {
        return (string) $this->email;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    public function setRoles(array $roles): self
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): self
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Returning a salt is only needed, if you are not using a modern
     * hashing algorithm (e.g. bcrypt or sodium) in your security.yaml.
     *
     * @see UserInterface
     */
    public function getSalt(): ?string
    {
        return null;
    }

    /**
     * @see UserInterface
     */
    public function eraseCredentials()
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
    }

    public function isVerified(): bool
    {
        return $this->isVerified;
    }

    public function setIsVerified(bool $isVerified): self
    {
        $this->isVerified = $isVerified;

        return $this;
    }

    /**
     * @return Collection<int, Profile>
     */
    public function getProfiles(): Collection
    {
        return $this->Profiles;
    }

    public function addProfile(Profile $profile): self
    {
        if (!$this->Profiles->contains($profile)) {
            $this->Profiles[] = $profile;
        }

        return $this;
    }

    public function removeProfile(Profile $profile): self
    {
        $this->Profiles->removeElement($profile);

        return $this;
    }

    public function getEmployee(): ?Employee
    {
        return $this->Employee;
    }

    public function setEmployee(?Employee $Employee): self
    {
        // unset the owning side of the relation if necessary
        if ($Employee === null && $this->Employee !== null) {
            $this->Employee->setUser(null);
        }

        // set the owning side of the relation if necessary
        if ($Employee !== null && $Employee->getUser() !== $this) {
            $Employee->setUser($this);
        }

        $this->Employee = $Employee;

        return $this;
    }

    public function __toString()
    {
        return $this->getUsername();
    }

    public function getSignatureDocument(): ?string
    {
        return $this->SignatureDocument;
    }

    public function setSignatureDocument(?string $SignatureDocument): self
    {
        $this->SignatureDocument = $SignatureDocument;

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
            $contract->setCurrentSigner($this);
        }

        return $this;
    }

    public function removeContract(Contracts $contract): self
    {
        if ($this->Contracts->removeElement($contract)) {
            // set the owning side to null (unless already changed)
            if ($contract->getCurrentSigner() === $this) {
                $contract->setCurrentSigner(null);
            }
        }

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
            $contractCommentary->setUser($this);
        }

        return $this;
    }

    public function removeContractCommentary(ContractCommentary $contractCommentary): self
    {
        if ($this->ContractCommentaries->removeElement($contractCommentary)) {
            // set the owning side to null (unless already changed)
            if ($contractCommentary->getUser() === $this) {
                $contractCommentary->setUser(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, SignersCategory>
     */
    public function getSignersCategories(): Collection
    {
        return $this->SignersCategories;
    }

    public function addSignersCategory(SignersCategory $signersCategory): self
    {
        if (!$this->SignersCategories->contains($signersCategory)) {
            $this->SignersCategories[] = $signersCategory;
            $signersCategory->addUser($this);
        }

        return $this;
    }

    public function removeSignersCategory(SignersCategory $signersCategory): self
    {
        if ($this->SignersCategories->removeElement($signersCategory)) {
            $signersCategory->removeUser($this);
        }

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
            $employeeTeacherSwapCommentary->setUser($this);
        }

        return $this;
    }

    public function removeEmployeeTeacherSwapCommentary(EmployeeTeacherSwapCommentary $employeeTeacherSwapCommentary): self
    {
        if ($this->EmployeeTeacherSwapCommentaries->removeElement($employeeTeacherSwapCommentary)) {
            // set the owning side to null (unless already changed)
            if ($employeeTeacherSwapCommentary->getUser() === $this) {
                $employeeTeacherSwapCommentary->setUser(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Newspaper>
     */
    public function getNewspapers(): Collection
    {
        return $this->Newspapers;
    }

    public function addNewspaper(Newspaper $newspaper): self
    {
        if (!$this->Newspapers->contains($newspaper)) {
            $this->Newspapers[] = $newspaper;
            $newspaper->setUser($this);
        }

        return $this;
    }

    public function removeNewspaper(Newspaper $newspaper): self
    {
        if ($this->Newspapers->removeElement($newspaper)) {
            // set the owning side to null (unless already changed)
            if ($newspaper->getUser() === $this) {
                $newspaper->setUser(null);
            }
        }

        return $this;
    }

}
