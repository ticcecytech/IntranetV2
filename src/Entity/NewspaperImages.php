<?php

namespace App\Entity;

use App\Repository\NewspaperImagesRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=NewspaperImagesRepository::class)
 */
class NewspaperImages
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
     * @ORM\Column(type="string", length=4294967292, nullable=true)
     */
    private $DocumentBase64;

    /**
     * @ORM\Column(type="string", length=4294967292, nullable=true)
     */
    private $DocumentServerRoute;

    /**
     * @ORM\Column(type="datetime")
     */
    private $PostDate;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $Active;

    /**
     * @ORM\ManyToOne(targetEntity=Newspaper::class, inversedBy="NewspaperImages")
     */
    private $Newspaper;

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

    public function getDocumentBase64(): ?string
    {
        return $this->DocumentBase64;
    }

    public function setDocumentBase64(?string $DocumentBase64): self
    {
        $this->DocumentBase64 = $DocumentBase64;

        return $this;
    }

    public function getDocumentServerRoute(): ?string
    {
        return $this->DocumentServerRoute;
    }

    public function setDocumentServerRoute(?string $DocumentServerRoute): self
    {
        $this->DocumentServerRoute = $DocumentServerRoute;

        return $this;
    }

    public function getPostDate(): ?\DateTimeInterface
    {
        return $this->PostDate;
    }

    public function setPostDate(\DateTimeInterface $PostDate): self
    {
        $this->PostDate = $PostDate;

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

    public function getNewspaper(): ?Newspaper
    {
        return $this->Newspaper;
    }

    public function setNewspaper(?Newspaper $Newspaper): self
    {
        $this->Newspaper = $Newspaper;

        return $this;
    }

    public function __toString()
    {
        return $this->getName();
    }
}
