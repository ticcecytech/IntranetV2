<?php

namespace App\Entity;

use App\Repository\EmployeeTeacherSwapCommentaryRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=EmployeeTeacherSwapCommentaryRepository::class)
 */
class EmployeeTeacherSwapCommentary
{
    /**
     * @ORM\Id
     * @ORM\Column(type="string", unique=true)
     * @ORM\GeneratedValue(strategy="CUSTOM")
     * @ORM\CustomIdGenerator(class="doctrine.uuid_generator")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=4294967292)
     */
    private $Content;

    /**
     * @ORM\ManyToOne(targetEntity=EmployeeTeacherSwap::class, inversedBy="EmployeeTeacherSwapCommentaries")
     */
    private $EmployeeTeacherSwap;

    /**
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="EmployeeTeacherSwapCommentaries")
     */
    private $User;

    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $PostDate;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getContent(): ?string
    {
        return $this->Content;
    }

    public function setContent(string $Content): self
    {
        $this->Content = $Content;

        return $this;
    }

    public function getEmployeeTeacherSwap(): ?EmployeeTeacherSwap
    {
        return $this->EmployeeTeacherSwap;
    }

    public function setEmployeeTeacherSwap(?EmployeeTeacherSwap $EmployeeTeacherSwap): self
    {
        $this->EmployeeTeacherSwap = $EmployeeTeacherSwap;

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

    public function getPostDate(): ?\DateTimeInterface
    {
        return $this->PostDate;
    }

    public function setPostDate(?\DateTimeInterface $PostDate): self
    {
        $this->PostDate = $PostDate;

        return $this;
    }
}
