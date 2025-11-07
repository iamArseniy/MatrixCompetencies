<?php

namespace App\Entity;

use App\Repository\TaskQuestionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: TaskQuestionRepository::class)]
class TaskQuestion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['taskQuestion:read','exercise:read', 'exerciseRunTask:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['taskQuestion:read','exercise:read', 'exerciseRunTask:read'])]
    private ?string $name = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['taskQuestion:read','exercise:read', 'exerciseRunTask:read'])]
    private ?string $text = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['taskQuestion:read','exercise:read', 'exerciseRunTask:read'])]
    private ?string $hint = null;

    #[ORM\Column]
    private ?bool $isActive = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['taskQuestion:read','exercise:read', 'exerciseRunTask:read'])]
    private ?string $image = null;

    #[ORM\ManyToOne(inversedBy: 'taskQuestions')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['taskQuestion:read'])]
    private ?Exercise $exercise = null;

    /**
     * @var Collection<int, TaskResponse>
     */
    #[ORM\OneToMany(targetEntity: TaskResponse::class, mappedBy: 'taskQuestion')]
    private Collection $taskResponses;

    public function __construct()
    {
        $this->taskResponses = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getText(): ?string
    {
        return $this->text;
    }

    public function setText(string $text): static
    {
        $this->text = $text;

        return $this;
    }

    public function getHint(): ?string
    {
        return $this->hint;
    }

    public function setHint(?string $hint): static
    {
        $this->hint = $hint;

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

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): static
    {
        $this->image = $image;

        return $this;
    }

    public function getExercise(): ?Exercise
    {
        return $this->exercise;
    }

    public function setExercise(?Exercise $exercise): static
    {
        $this->exercise = $exercise;

        return $this;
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

    /**
     * @return Collection<int, TaskResponse>
     */
    public function getTaskResponses(): Collection
    {
        return $this->taskResponses;
    }

    public function addTaskResponse(TaskResponse $taskResponse): static
    {
        if (!$this->taskResponses->contains($taskResponse)) {
            $this->taskResponses->add($taskResponse);
            $taskResponse->setTaskQuestion($this);
        }

        return $this;
    }

    public function removeTaskResponse(TaskResponse $taskResponse): static
    {
        if ($this->taskResponses->removeElement($taskResponse)) {
            // set the owning side to null (unless already changed)
            if ($taskResponse->getTaskQuestion() === $this) {
                $taskResponse->setTaskQuestion(null);
            }
        }

        return $this;
    }
}
