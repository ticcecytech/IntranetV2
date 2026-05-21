<?php

namespace App\Entity;

use App\Repository\NewspaperRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=NewspaperRepository::class)
 */
class Newspaper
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
    private $Title;

    /**
     * @ORM\Column(type="string", length=4294967292)
     */
    private $Content;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $Main;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $Expiration;

    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $ExpirationStartDate;

    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $ExpirationEndDate;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $Type;

    /**
     * @ORM\Column(type="datetime")
     */
    private $RegisterDate;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $Active;

    /**
     * @ORM\Column(type="string", length=800, nullable=true)
     */
    private $Labels;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $Likes;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $Dislikes;

    /**
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="Newspapers")
     */
    private $User;

    /**
     * @ORM\OneToMany(targetEntity=NewspaperImages::class, mappedBy="Newspaper")
     */
    private $NewspaperImages;

    /**
     * @ORM\Column(type="string", length=4294967292)
     */
    private $MainImage;

    public function __construct()
    {
        $this->NewspaperImages = new ArrayCollection();
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->Title;
    }

    public function setTitle(string $Title): self
    {
        $this->Title = $Title;

        return $this;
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

    public function isMain(): ?bool
    {
        return $this->Main;
    }

    public function setMain(?bool $Main): self
    {
        $this->Main = $Main;

        return $this;
    }

    public function isExpiration(): ?bool
    {
        return $this->Expiration;
    }

    public function setExpiration(?bool $Expiration): self
    {
        $this->Expiration = $Expiration;

        return $this;
    }

    public function getExpirationStartDate(): ?\DateTimeInterface
    {
        return $this->ExpirationStartDate;
    }

    public function setExpirationStartDate(?\DateTimeInterface $ExpirationStartDate): self
    {
        $this->ExpirationStartDate = $ExpirationStartDate;

        return $this;
    }

    public function getExpirationEndDate(): ?\DateTimeInterface
    {
        return $this->ExpirationEndDate;
    }

    public function setExpirationEndDate(?\DateTimeInterface $ExpirationEndDate): self
    {
        $this->ExpirationEndDate = $ExpirationEndDate;

        return $this;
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

    public function getRegisterDate(): ?\DateTimeInterface
    {
        return $this->RegisterDate;
    }

    public function setRegisterDate(\DateTimeInterface $RegisterDate): self
    {
        $this->RegisterDate = $RegisterDate;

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

    public function getLabels(): ?string
    {
        return $this->Labels;
    }

    public function setLabels(?string $Labels): self
    {
        $this->Labels = $Labels;

        return $this;
    }

    public function getLikes(): ?int
    {
        return $this->Likes;
    }

    public function setLikes(?int $Likes): self
    {
        $this->Likes = $Likes;

        return $this;
    }

    public function getDislikes(): ?int
    {
        return $this->Dislikes;
    }

    public function setDislikes(?int $Dislikes): self
    {
        $this->Dislikes = $Dislikes;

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

    /**
     * @return Collection<int, NewspaperImages>
     */
    public function getNewspaperImages(): Collection
    {
        return $this->NewspaperImages;
    }

    public function addNewspaperImage(NewspaperImages $newspaperImage): self
    {
        if (!$this->NewspaperImages->contains($newspaperImage)) {
            $this->NewspaperImages[] = $newspaperImage;
            $newspaperImage->setNewspaper($this);
        }

        return $this;
    }

    public function removeNewspaperImage(NewspaperImages $newspaperImage): self
    {
        if ($this->NewspaperImages->removeElement($newspaperImage)) {
            // set the owning side to null (unless already changed)
            if ($newspaperImage->getNewspaper() === $this) {
                $newspaperImage->setNewspaper(null);
            }
        }

        return $this;
    }

    public function getMainImage(): ?string
    {
        return $this->MainImage;
    }

    public function setMainImage(string $MainImage): self
    {
        $this->MainImage = $MainImage;

        return $this;
    }

    public function __toString()
    {
        return $this->getTitle();
    }
}
