<?php

namespace App\Entity;

use App\Repository\TagRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: TagRepository::class)]
class Tag
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['tag:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['tag:read'])]
    private ?string $name = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['tag:read'])]
    private ?string $description = null;

    /**
     * @var Collection<int, User>
     */

    #[ORM\Column]
    private ?bool $isActive = null;

    /**
     * @var Collection<int, UserTag>
     */
    #[ORM\OneToMany(targetEntity: UserTag::class, mappedBy: 'tag')]
    private Collection $userTags;

    public function __construct()
    {
        $this->userTags = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return Collection<int, User>
     */

    public function isActive(): ?bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): static
    {
        $this->isActive = $isActive;

        return $this;
    }

    /**
     * @return Collection<int, UserTag>
     */
    public function getUserTags(): Collection
    {
        return $this->userTags;
    }

    public function addUserTag(UserTag $userTag): static
    {
        if (!$this->userTags->contains($userTag)) {
            $this->userTags->add($userTag);
            $userTag->setTag($this);
        }

        return $this;
    }

    public function removeUserTag(UserTag $userTag): static
    {
        if ($this->userTags->removeElement($userTag)) {
            // set the owning side to null (unless already changed)
            if ($userTag->getTag() === $this) {
                $userTag->setTag(null);
            }
        }

        return $this;
    }
}
