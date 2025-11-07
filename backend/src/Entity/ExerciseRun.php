<?php

namespace App\Entity;

use App\Enum\Status;
use App\Repository\ExerciseRepository;
use App\Repository\ExerciseRunRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: ExerciseRunRepository::class)]
class ExerciseRun
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['exerciseRun:read', 'exerciseRunCreate:read', 'exerciseRunTitle:read', 'exerciseRunTest:read', 'exerciseRunTask:read', 'notifications:read', 'exerciseRunTitleBig:read'])]
    private ?int $id = null;

    #[ORM\Column]
    #[Groups(['exerciseRun:read', 'exerciseRunCreate:read', 'exerciseRunTest:read', 'exerciseRunTask:read', 'exerciseRunTitleBig:read'])]
    private ?\DateTimeImmutable $startedAt = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['exerciseRunTitle:read', 'notifications:read', 'exerciseRunTitleBig:read'])]
    private ?\DateTimeImmutable $endedAt = null;

    #[ORM\Column(enumType: Status::class)]
    #[Groups(['exerciseRun:read', 'exerciseRunCreate:read', 'exerciseRunTitle:read', 'exerciseRunTest:read', 'exerciseRunTask:read', 'notifications:read', 'exerciseRunTitleBig:read'])]
    private ?Status $status = null;

    #[ORM\Column(nullable: true)]
    private ?float $score = null;

    #[ORM\ManyToOne(inversedBy: 'exerciseRuns')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['exerciseRun:read', 'exerciseRunCreate:read', 'exerciseRunTitle:read', 'exerciseRunTitleBig:read'])]
    private ?Exercise $exercise = null;

    #[ORM\ManyToOne(inversedBy: 'exerciseRuns')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['exerciseRun:read', 'exerciseRunTest:read', 'exerciseRunTask:read', 'notifications:read'])]
    private ?User $employee = null;

    /**
     * @var Collection<int, Response>
     */
    #[ORM\OneToMany(targetEntity: Response::class, mappedBy: 'exerciseRun')]
    #[Groups(['exerciseRunTest:read'])]
    private Collection $responses;

    /**
     * @var Collection<int, TaskResponse>
     */
    #[ORM\OneToMany(targetEntity: TaskResponse::class, mappedBy: 'exerciseRun')]
    #[Groups(['exerciseRunTask:read'])]
    private Collection $taskResponses;

    #[ORM\Column(nullable: true)]
    #[Groups(['exerciseRunTitle:read', 'exerciseRunTitleBig:read', 'exerciseRunTest:read', 'exerciseRunTask:read'])]
    private ?float $resultScore = null;

    /**
     * @var Collection<int, TestRunNotification>
     */
    #[ORM\OneToMany(targetEntity: TestRunNotification::class, mappedBy: 'exerciseRun')]
    private Collection $testRunNotifications;

    public function __construct()
    {
        $this->responses = new ArrayCollection();
        $this->taskResponses = new ArrayCollection();
        $this->testRunNotifications = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStartedAt(): ?\DateTimeImmutable
    {
        return $this->startedAt;
    }

    public function setStartedAt(\DateTimeImmutable $startedAt): static
    {
        $this->startedAt = $startedAt;

        return $this;
    }

    public function getEndedAt(): ?\DateTimeImmutable
    {
        return $this->endedAt;
    }

    public function setEndedAt(?\DateTimeImmutable $endedAt): static
    {
        $this->endedAt = $endedAt;

        return $this;
    }

    public function getStatus(): ?Status
    {
        return $this->status;
    }

    public function setStatus(Status $status): static
    {
        $this->status = $status;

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

    public function getExercise(): ?Exercise
    {
        return $this->exercise;
    }

    public function setExercise(?Exercise $exercise): static
    {
        $this->exercise = $exercise;

        return $this;
    }

    public function getEmployee(): ?User
    {
        return $this->employee;
    }

    public function setEmployee(?User $employee): static
    {
        $this->employee = $employee;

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
            $response->setExerciserun($this);
        }

        return $this;
    }

    public function removeResponse(Response $response): static
    {
        if ($this->responses->removeElement($response)) {
            // set the owning side to null (unless already changed)
            if ($response->getExerciseRun() === $this) {
                $response->setExerciserun(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, TaskResponse>
     */
    public function getTaskResponses(): Collection
    {
        return $this->taskResponses;
    }

    public function addAssignmentResponse(TaskResponse $assignmentResponse): static
    {
        if (!$this->taskResponses->contains($assignmentResponse)) {
            $this->taskResponses->add($assignmentResponse);
            $assignmentResponse->setExerciseRun($this);
        }

        return $this;
    }

    public function removeAssignmentResponse(TaskResponse $assignmentResponse): static
    {
        if ($this->taskResponses->removeElement($assignmentResponse)) {
            // set the owning side to null (unless already changed)
            if ($assignmentResponse->getExerciseRun() === $this) {
                $assignmentResponse->setExerciseRun(null);
            }
        }

        return $this;
    }

    public function getResultScore(): ?float
    {
        return $this->resultScore;
    }

    public function setResultScore(?float $resultScore): static
    {
        $this->resultScore = $resultScore;

        return $this;
    }

    /**
     * @return Collection<int, TestRunNotification>
     */
    public function getTestRunNotifications(): Collection
    {
        return $this->testRunNotifications;
    }

    public function addTestRunNotification(TestRunNotification $testRunNotification): static
    {
        if (!$this->testRunNotifications->contains($testRunNotification)) {
            $this->testRunNotifications->add($testRunNotification);
            $testRunNotification->setExerciseRun($this);
        }

        return $this;
    }

    public function removeTestRunNotification(TestRunNotification $testRunNotification): static
    {
        if ($this->testRunNotifications->removeElement($testRunNotification)) {
            // set the owning side to null (unless already changed)
            if ($testRunNotification->getExerciseRun() === $this) {
                $testRunNotification->setExerciseRun(null);
            }
        }

        return $this;
    }
}
