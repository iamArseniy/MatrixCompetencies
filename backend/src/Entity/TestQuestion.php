<?php

namespace App\Entity;

use App\Enum\TestQuestionType;
use App\Repository\TestQuestionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: TestQuestionRepository::class)]
class TestQuestion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['testQuestion:read','exercise:read', 'exerciseRunTest:read'])]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['testQuestion:read', 'exercise:read', 'exerciseRunTest:read'])]
    private ?string $text = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['testQuestion:read', 'exerciseRunTest:read'])]
    private ?string $hint = null;

    #[ORM\Column]
    #[Groups('testQuestion:read')]
    private ?int $countRights = null;

    #[ORM\Column(enumType: TestQuestionType::class)]
    #[Groups(['testQuestion:read','exercise:read', 'exerciseRunTest:read'])]
    private ?TestQuestionType $type = null;

    /**
     * @var Collection<int, AnswerOption>
     */
    #[ORM\OneToMany(targetEntity: AnswerOption::class, mappedBy: 'testQuestion')]
    #[Groups(['testQuestion:read','exercise:read', 'exerciseRunTest:read'])]
    private Collection $answerOptions;

    /**
     * @var Collection<int, Response>
     */
    #[ORM\OneToMany(targetEntity: Response::class, mappedBy: 'testQuestion')]
    private Collection $responses;

    #[ORM\Column]
    private ?bool $isActive = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['testQuestion:read','exercise:read', 'exerciseRunTest:read'])]
    private ?string $image = null;

    /**
     * @var Collection<int, ExerciseTestQuestion>
     */
    #[ORM\OneToMany(targetEntity: ExerciseTestQuestion::class, mappedBy: 'testQuestion')]
    private Collection $exerciseTestQuestions;

    #[ORM\ManyToOne(inversedBy: 'testQuestions')]
    #[Groups('testQuestion:read')]
    private ?Skill $skill = null;

    public function __construct()
    {
        $this->answerOptions = new ArrayCollection();
        $this->responses = new ArrayCollection();
        $this->exerciseTestQuestions = new ArrayCollection();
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

    public function getCountRights(): ?int
    {
        return $this->countRights;
    }

    public function setCountRights(int $countRights): static
    {
        $this->countRights = $countRights;

        return $this;
    }

    public function getType(): ?TestQuestionType
    {
        return $this->type;
    }

    public function setType(TestQuestionType $type): static
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return Collection<int, AnswerOption>
     */
    public function getAnswerOptions(): Collection
    {
        return $this->answerOptions;
    }

    public function addAnswerOption(AnswerOption $answerOption): static
    {
        if (!$this->answerOptions->contains($answerOption)) {
            $this->answerOptions->add($answerOption);
            $answerOption->setTestQuestion($this);
        }

        return $this;
    }

    public function removeAnswerOption(AnswerOption $answerOption): static
    {
        if ($this->answerOptions->removeElement($answerOption)) {
            // set the owning side to null (unless already changed)
            if ($answerOption->getTestQuestion() === $this) {
                $answerOption->setTestQuestion(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Response>
     */
    public function getResponses(): Collection
    {
        return $this->responses;
    }

    public function addResponse(Response $response): static
    {
        if (!$this->responses->contains($response)) {
            $this->responses->add($response);
            $response->setTestQuestion($this);
        }

        return $this;
    }

    public function removeResponse(Response $response): static
    {
        if ($this->responses->removeElement($response)) {
            // set the owning side to null (unless already changed)
            if ($response->getTestQuestion() === $this) {
                $response->setTestQuestion(null);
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

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): static
    {
        $this->image = $image;

        return $this;
    }

    /**
     * @return Collection<int, ExerciseTestQuestion>
     */
    public function getExerciseTestQuestions(): Collection
    {
        return $this->exerciseTestQuestions;
    }

    public function addExerciseTestQuestion(ExerciseTestQuestion $exerciseTestQuestion): static
    {
        if (!$this->exerciseTestQuestions->contains($exerciseTestQuestion)) {
            $this->exerciseTestQuestions->add($exerciseTestQuestion);
            $exerciseTestQuestion->setTestQuestion($this);
        }

        return $this;
    }

    public function removeExerciseTestQuestion(ExerciseTestQuestion $exerciseTestQuestion): static
    {
        if ($this->exerciseTestQuestions->removeElement($exerciseTestQuestion)) {
            // set the owning side to null (unless already changed)
            if ($exerciseTestQuestion->getTestQuestion() === $this) {
                $exerciseTestQuestion->setTestQuestion(null);
            }
        }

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
}
