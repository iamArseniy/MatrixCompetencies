<?php

namespace App\Entity;

use App\Repository\TaskResponseRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: TaskResponseRepository::class)]
class TaskResponse
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups('exerciseRunTask:read')]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Groups('exerciseRunTask:read')]
    private ?string $userAnswer = null;

    #[ORM\Column(nullable: true)]
    private ?float $score = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['exerciseRunTest:read', 'exerciseRunTask:read'])]
    private ?string $comment = null;

    #[ORM\ManyToOne(inversedBy: 'taskResponses')]
    #[ORM\JoinColumn(nullable: false)]
    private ?ExerciseRun $exerciseRun = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\ManyToOne(inversedBy: 'taskResponses')]
    #[ORM\JoinColumn(nullable: false)]
    private ?TaskQuestion $taskQuestion = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserAnswer(): ?string
    {
        return $this->userAnswer;
    }

    public function setUserAnswer(string $userAnswer): static
    {
        $this->userAnswer = $userAnswer;

        return $this;
    }

    public function getScore(): ?int
    {
        return $this->score;
    }

    public function setScore(int $score): static
    {
        $this->score = $score;

        return $this;
    }

    public function getComment(): ?string
    {
        return $this->comment;
    }

    public function setComment(?string $comment): static
    {
        $this->comment = $comment;

        return $this;
    }

    public function getExerciseRun(): ?ExerciseRun
    {
        return $this->exerciseRun;
    }

    public function setExerciseRun(?ExerciseRun $exerciseRun): static
    {
        $this->exerciseRun = $exerciseRun;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    public function getTaskQuestion(): ?TaskQuestion
    {
        return $this->taskQuestion;
    }

    public function setTaskQuestion(?TaskQuestion $taskQuestion): static
    {
        $this->taskQuestion = $taskQuestion;

        return $this;
    }
}
