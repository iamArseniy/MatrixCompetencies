<?php

namespace App\Entity;

use App\Enum\CompetencyType;
use App\Repository\SkillRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: SkillRepository::class)]
class Skill
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['competency:read', 'skill:read', 'exercise:read', 'testQuestion:read','skillScoresForUser:read', 'competencyGroup:read', 'notifications:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['competency:read', 'skill:read', 'exercise:read', 'testQuestion:read', 'skillScoresForUser:read', 'competencyGroup:read', 'notifications:read'])]
    private ?string $name = null;

    #[Groups(['skill:read', 'competency:read', 'competencyGroup:read'])]
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(inversedBy: 'skills')]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups(['skill:read'])]
    private ?Competency $competency = null;

    /**
     * @var Collection<int, UserSkillScore>
     */
    #[ORM\OneToMany(targetEntity: UserSkillScore::class, mappedBy: 'skill')]
    private Collection $userSkillScores;

    /**
     * @var Collection<int, Exercise>
     */
    #[ORM\OneToMany(targetEntity: Exercise::class, mappedBy: 'skill')]
    private Collection $exercises;

    #[ORM\Column]
    private ?bool $isActive = null;

    #[ORM\Column]
    #[Groups(['skill:read', 'competency:read'])]
    private ?int $priority = null;

    /**
     * @var Collection<int, TestQuestion>
     */
    #[ORM\OneToMany(targetEntity: TestQuestion::class, mappedBy: 'skill')]
    private Collection $testQuestions;

    public function __construct()
    {
        $this->userSkillScores = new ArrayCollection();
        $this->exercises = new ArrayCollection();
        $this->testQuestions = new ArrayCollection();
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

    public function getCompetency(): ?Competency
    {
        return $this->competency;
    }

    public function setCompetency(?Competency $competency): static
    {
        $this->competency = $competency;

        return $this;
    }

    /**
     * @return Collection<int, UserSkillScore>
     */
    public function getUserSkillScores(): Collection
    {
        return $this->userSkillScores;
    }

    public function addUserSkillScore(UserSkillScore $userSkillScore): static
    {
        if (!$this->userSkillScores->contains($userSkillScore)) {
            $this->userSkillScores->add($userSkillScore);
            $userSkillScore->setSkill($this);
        }

        return $this;
    }

    public function removeUserSkillScore(UserSkillScore $userSkillScore): static
    {
        if ($this->userSkillScores->removeElement($userSkillScore)) {
            // set the owning side to null (unless already changed)
            if ($userSkillScore->getSkill() === $this) {
                $userSkillScore->setSkill(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Exercise>
     */
    public function getExercises(): Collection
    {
        return $this->exercises;
    }

    public function addTask(Exercise $task): static
    {
        if (!$this->exercises->contains($task)) {
            $this->exercises->add($task);
            $task->setSkill($this);
        }

        return $this;
    }

    public function removeTask(Exercise $task): static
    {
        if ($this->exercises->removeElement($task)) {
            // set the owning side to null (unless already changed)
            if ($task->getSkill() === $this) {
                $task->setSkill(null);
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

    public function getPriority(): ?int
    {
        return $this->priority;
    }

    public function setPriority(int $priority): static
    {
        $this->priority = $priority;

        return $this;
    }

    /**
     * @return Collection<int, TestQuestion>
     */
    public function getTestQuestions(): Collection
    {
        return $this->testQuestions;
    }

    public function addTestQuestion(TestQuestion $testQuestion): static
    {
        if (!$this->testQuestions->contains($testQuestion)) {
            $this->testQuestions->add($testQuestion);
            $testQuestion->setSkill($this);
        }

        return $this;
    }

    public function removeTestQuestion(TestQuestion $testQuestion): static
    {
        if ($this->testQuestions->removeElement($testQuestion)) {
            // set the owning side to null (unless already changed)
            if ($testQuestion->getSkill() === $this) {
                $testQuestion->setSkill(null);
            }
        }

        return $this;
    }
}
