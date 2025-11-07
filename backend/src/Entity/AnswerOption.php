<?php

namespace App\Entity;

use App\Repository\AnswerOptionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: AnswerOptionRepository::class)]
class AnswerOption
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["answerOption:read",'exercise:read', 'exerciseRunTest:read'])]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Groups(["answerOption:read",'exercise:read', 'exerciseRunTest:read'])]
    private ?string $text = null;

    #[ORM\Column]
    #[Groups(["adminAnswerOption:read"])]
    private ?bool $isCorrect = null;

    #[ORM\ManyToOne(inversedBy: 'answerOptions')]
    #[ORM\JoinColumn(nullable: true)]
    private ?TestQuestion $testQuestion = null;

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

    public function isCorrect(): ?bool
    {
        return $this->isCorrect;
    }

    public function setIsCorrect(bool $isCorrect): static
    {
        $this->isCorrect = $isCorrect;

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
