<?php

namespace App\Entity;

use App\Repository\ExerciseTestQuestionRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: ExerciseTestQuestionRepository::class)]
class ExerciseTestQuestion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?bool $isActive = null;

    #[ORM\ManyToOne(inversedBy: 'exerciseTestQuestions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Exercise $exercise = null;

    #[ORM\ManyToOne(inversedBy: 'exerciseTestQuestions')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['exercise:read', 'exerciseRunTest:read'])]
    private ?TestQuestion $testQuestion = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getExercise(): ?Exercise
    {
        return $this->exercise;
    }

    public function setExercise(?Exercise $exercise): static
    {
        $this->exercise = $exercise;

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
}
