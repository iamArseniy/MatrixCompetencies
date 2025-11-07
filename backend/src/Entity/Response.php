<?php

namespace App\Entity;

use App\Repository\ResponseRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: ResponseRepository::class)]
class Response
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['exerciseRunTest:read'])]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    #[Groups('exerciseRunTest:read')]
    private ?float $score = null;

    #[ORM\Column(type: Types::JSON)]
    #[Groups('exerciseRunTest:read')]
    private array $answers = [];

    #[ORM\ManyToOne(inversedBy: 'responses')]
    #[ORM\JoinColumn(nullable: false)]
    private ?ExerciseRun $exerciseRun = null;

    #[ORM\ManyToOne(inversedBy: 'responses')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups('exerciseRunTest:read')]
    private ?TestQuestion $testQuestion = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups('exerciseRunTest:read')]
    private ?string $inputAnswer = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['exerciseRunTest:read', 'exerciseRunTask:read'])]
    private ?string $comment = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getAnswers(): array
    {
        return $this->answers;
    }

    public function setAnswers(array $answers): static
    {
        $this->answers = $answers;

        return $this;
    }

    public function getExerciseRun(): ?ExerciseRun
    {
        return $this->exerciseRun;
    }

    public function setExerciseRun(?ExerciseRun $exercise_run): static
    {
        $this->exerciseRun = $exercise_run;

        return $this;
    }

    public function getTestQuestion(): ?TestQuestion
    {
        return $this->testQuestion;
    }

    public function setTestQuestion(?TestQuestion $testQuestion): static
    {
        $this->testQuestion = $testQuestion;

        return $this;
    }

    public function getInputAnswer(): ?string
    {
        return $this->inputAnswer;
    }

    public function setInputAnswer(?string $input_answer): static
    {
        $this->inputAnswer = $input_answer;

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

    public function getComment(): ?string
    {
        return $this->comment;
    }

    public function setComment(?string $comment): static
    {
        $this->comment = $comment;

        return $this;
    }
}
