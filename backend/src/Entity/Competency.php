<?php

namespace App\Entity;

use App\Enum\CompetencyType;
use App\Repository\CompetencyRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: CompetencyRepository::class)]
class Competency
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["competency:read", "competencyCreate:read", 'competencyGroup:read','competencyGroupForUser:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(["competency:read", "competencyCreate:read", 'competencyGroup:read','competencyGroupForUser:read'])]
    private ?string $name = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(["competency:read", "competencyCreate:read", 'competencyGroup:read'])]
    private ?string $description = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    /**
     * @var Collection<int, Skill>
     */
    #[ORM\OneToMany(targetEntity: Skill::class, mappedBy: 'competency')]
    #[Groups(["competency:read", 'competencyGroup:read'])]
    private Collection $skills;

    /**
     * @var Collection<int, UserCompetencyScore>
     */
    #[ORM\OneToMany(targetEntity: UserCompetencyScore::class, mappedBy: 'competency')]
    private Collection $userCompetencyScores;

    #[ORM\Column]
    private ?bool $isActive = null;

    #[ORM\Column(enumType: CompetencyType::class)]
    #[Groups(["competency:read", 'competencyGroup:read'])]
    private ?CompetencyType $type = null;

    #[ORM\ManyToOne(inversedBy: 'competencies')]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups(["competency:read"])]
    private ?CompetencyGroup $competencyGroup = null;

    public function __construct()
    {
        $this->skills = new ArrayCollection();
        $this->userCompetencyScores = new ArrayCollection();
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

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getCompetencyGroup(): ?CompetencyGroup
    {
        return $this->competencyGroup;
    }

    public function setCompetencyGroup(?CompetencyGroup $competencyGroup): void
    {
        $this->competencyGroup = $competencyGroup;
    }

    /**
     * @return Collection<int, Skill>
     */
    public function getSkills(): Collection
    {
        return $this->skills;
    }

    public function addSkill(Skill $skill): static
    {
        if (!$this->skills->contains($skill)) {
            $this->skills->add($skill);
            $skill->setCompetency($this);
        }

        return $this;
    }

    public function removeSkill(Skill $skill): static
    {
        if ($this->skills->removeElement($skill)) {
            // set the owning side to null (unless already changed)
            if ($skill->getCompetency() === $this) {
                $skill->setCompetency(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, UserCompetencyScore>
     */
    public function getUserCompetencyScores(): Collection
    {
        return $this->userCompetencyScores;
    }

    public function addUserCompetencyScore(UserCompetencyScore $userCompetencyScore): static
    {
        if (!$this->userCompetencyScores->contains($userCompetencyScore)) {
            $this->userCompetencyScores->add($userCompetencyScore);
            $userCompetencyScore->setCompetency($this);
        }

        return $this;
    }

    public function removeUserCompetencyScore(UserCompetencyScore $userCompetencyScore): static
    {
        if ($this->userCompetencyScores->removeElement($userCompetencyScore)) {
            // set the owning side to null (unless already changed)
            if ($userCompetencyScore->getCompetency() === $this) {
                $userCompetencyScore->setCompetency(null);
            }
        }

        return $this;
    }

    public function isActive(): ?bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): static
    {
        $this->isActive = $isActive;

        return $this;
    }

    public function getType(): ?CompetencyType
    {
        return $this->type;
    }

    public function setType(CompetencyType $type): static
    {
        $this->type = $type;

        return $this;
    }
}
