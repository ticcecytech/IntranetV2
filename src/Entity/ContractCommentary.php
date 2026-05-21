<?php

namespace App\Entity;

use App\Repository\ContractCommentaryRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=ContractCommentaryRepository::class)
 */
class ContractCommentary
{
    /**
     * @ORM\Id
     * @ORM\Column(type="string", unique=true)
     * @ORM\GeneratedValue(strategy="CUSTOM")
     * @ORM\CustomIdGenerator(class="doctrine.uuid_generator")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=2000, nullable=true)
     */
    private $Content;

    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $PostDate;

    /**
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="ContractCommentaries")
     */
    private $User;

    /**
     * @ORM\ManyToOne(targetEntity=Contracts::class, inversedBy="ContractCommentaries")
     */
    private $Contract;

    public function getId(): ?string
    {
        return $this->id;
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

    public function getPostDate(): ?\DateTimeInterface
    {
        return $this->PostDate;
    }

    public function setPostDate(?\DateTimeInterface $PostDate): self
    {
        $this->PostDate = $PostDate;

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

    public function getContract(): ?Contracts
    {
        return $this->Contract;
    }

    public function setContract(?Contracts $Contract): self
    {
        $this->Contract = $Contract;

        return $this;
    }

    public function __toString()
    {
        return $this->getContent();
    }
}
