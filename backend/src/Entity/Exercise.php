<?php

namespace App\Entity;

use App\Enum\ExerciseType;
use App\Repository\ExerciseRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Serializer\Attribute\MaxDepth;

#[ORM\Entity(repositoryClass: ExerciseRepository::class)]
class Exercise
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['exercise:read', 'taskQuestion:read', 'exerciseRunTest:read', 'exerciseRunTask:read', 'exerciseRunCreate:read','exerciseBySkill:read', 'exerciseRunTitle:read', 'exerciseRunTitleBig:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['exercise:read', 'taskQuestion:read', 'exerciseRunTest:read', 'exerciseRunTask:read', 'exerciseRunCreate:read','exerciseBySkill:read', 'exerciseRunTitleBig:read'])]
    private ?string $name = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['exercise:read', 'exerciseRunTest:read', 'exerciseRunTask:read', 'exerciseRunCreate:read'])]
    private ?string $description = null;

    #[ORM\Column(enumType: ExerciseType::class)]
    #[Groups(['exercise:read', 'exerciseRunTest:read', 'exerciseRunTask:read', 'exerciseRunCreate:read', 'exerciseRunTitleBig:read'])]
    private ?ExerciseType $type = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['exercise:read'])]
    private ?int $maxScore = null;

    #[ORM\Column]
    #[Groups(['exercise:read'])]
    private ?int $version = null;

    #[ORM\Column]
    #[Groups(['exercise:read'])]
    private ?bool $isActive = null;

    #[ORM\ManyToOne(inversedBy: 'createdExercise')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['exercise:read'])]
    private ?User $creatorUser = null;

    #[ORM\ManyToOne(inversedBy: 'exercise')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['exercise:read'])]
    private ?Skill $skill = null;

    #[ORM\OneToOne(targetEntity: self::class)]
    #[ORM\JoinColumn(
        name: "first_exercise_id",
        referencedColumnName: "id",
        nullable: true,
        onDelete: "SET NULL"
    )]
    private ?self $firstExercise = null;

    /**
     * @var Collection<int, ExerciseRun>
     */
    #[ORM\OneToMany(targetEntity: ExerciseRun::class, mappedBy: 'exercise')]
    private Collection $exerciseRuns;

    /**
     * @var Collection<int, TaskQuestion>
     */
    #[ORM\OneToMany(targetEntity: TaskQuestion::class, mappedBy: 'exercise')]
    #[Groups(['exercise:read'])]
    private Collection $taskQuestions;

    /**
     * @var Collection<int, ExerciseTestQuestion>
     */
    #[ORM\OneToMany(targetEntity: ExerciseTestQuestion::class, mappedBy: 'exercise')]
    #[Groups(['exercise:read'])]
    private Collection $exerciseTestQuestions;

    #[ORM\Column]
    #[Groups(['exercise:read'])]
    private ?bool $published = null;

    public function __construct()
    {
        $this->exerciseRuns = new ArrayCollection();
        $this->taskQuestions = new ArrayCollection();
        $this->exerciseTestQuestions = new ArrayCollection();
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

    public function getType(): ?ExerciseType
    {
        return $this->type;
    }

    public function setType(ExerciseType $type): static
    {
        $this->type = $type;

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

    public function getMaxScore(): ?int
    {
        return $this->maxScore;
    }

    public function setMaxScore(int $maxScore): static
    {
        $this->maxScore = $maxScore;

        return $this;
    }

    public function getVersion(): ?int
    {
        return $this->version;
    }

    public function setVersion(int $version): static
    {
        $this->version = $version;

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

    public function getCreatorUser(): ?User
    {
        return $this->creatorUser;
    }

    public function setCreatorUser(?User $creatorUser): static
    {
        $this->creatorUser = $creatorUser;

        return $this;
    }

    public function getSkill(): ?Skill
    {
        return $this->skill;
    }

    public function setSkill(?Skill $skill): static
    {
        $this->skill = $skill;

        return $this;
    }

    public function getFirstExercise(): ?self
    {
        return $this->firstExercise;
    }

    public function setFirstExercise(?self $firstExercise): static
    {
        $this->firstExercise = $firstExercise;

        return $this;
    }

    /**
     * @return Collection<int, ExerciseRun>
     */
    public function getExerciseRuns(): Collection
    {
        return $this->exerciseRuns;
    }

    public function addTaskRun(ExerciseRun $taskRun): static
    {
        if (!$this->exerciseRuns->contains($taskRun)) {
            $this->exerciseRuns->add($taskRun);
            $taskRun->setExercise($this);
        }

        return $this;
    }

    public function removeTaskRun(ExerciseRun $taskRun): static
    {
        if ($this->exerciseRuns->removeElement($taskRun)) {
            // set the owning side to null (unless already changed)
            if ($taskRun->getExercise() === $this) {
                $taskRun->setExercise(null);
            }
        }

        return $this;
    }
    /**
     * @return Collection<int, TaskQuestion>
     */
    public function getTaskQuestions(): Collection
    {
        return $this->taskQuestions;
    }

    public function addTaskQuestion(TaskQuestion $taskQuestion): static
    {
        if (!$this->taskQuestions->contains($taskQuestion)) {
            $this->taskQuestions->add($taskQuestion);
            $taskQuestion->setExercise($this);
        }

        return $this;
    }

    public function removeTaskQuestion(TaskQuestion $taskQuestion): static
    {
        if ($this->taskQuestions->removeElement($taskQuestion)) {
            // set the owning side to null (unless already changed)
            if ($taskQuestion->getExercise() === $this) {
                $taskQuestion->setExercise(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ExerciseTestQuestion>
     */
    #[Groups(['exercise:read'])]
    public function getTestQuestions(): array
    {
        return $this->exerciseTestQuestions->map(fn($etq) => $etq->getTestQuestion())->toArray();
    }

    public function addExerciseTestQuestion(ExerciseTestQuestion $exerciseTestQuestion): static
    {
        if (!$this->exerciseTestQuestions->contains($exerciseTestQuestion)) {
            $this->exerciseTestQuestions->add($exerciseTestQuestion);
            $exerciseTestQuestion->setExercise($this);
        }

        return $this;
    }

    public function removeExerciseTestQuestion(ExerciseTestQuestion $exerciseTestQuestion): static
    {
        if ($this->exerciseTestQuestions->removeElement($exerciseTestQuestion)) {
            // set the owning side to null (unless already changed)
            if ($exerciseTestQuestion->getExercise() === $this) {
                $exerciseTestQuestion->setExercise(null);
            }
        }

        return $this;
    }

    public function isPublished(): ?bool
    {
        return $this->published;
    }

    public function setPublished(bool $published): static
    {
        $this->published = $published;

        return $this;
    }
}
