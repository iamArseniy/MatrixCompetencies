<?php

namespace App\Entity;

use App\Repository\TestRunNotificationRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: TestRunNotificationRepository::class)]
class TestRunNotification
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups('notifications:read')]
    private ?int $id = null;

    #[ORM\Column]
    private ?bool $checked = null;

    #[ORM\Column]
    #[Groups('notifications:read')]
    private ?\DateTimeImmutable $endedAt = null;

    #[ORM\ManyToOne(inversedBy: 'testRunNotifications')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups('notifications:read')]
    private ?User $employee = null;

    #[ORM\ManyToOne(inversedBy: 'testRunNotifications')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups('notifications:read')]
    private ?ExerciseRun $exerciseRun = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function isChecked(): ?bool
    {
        return $this->checked;
    }

    public function setChecked(bool $checked): static
    {
        $this->checked = $checked;

        return $this;
    }

    public function getEndedAt(): ?\DateTimeImmutable
    {
        return $this->endedAt;
    }

    public function setEndedAt(\DateTimeImmutable $endedAt): static
    {
        $this->endedAt = $endedAt;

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

    public function getExerciseRun(): ?ExerciseRun
    {
        return $this->exerciseRun;
    }

    public function setExerciseRun(?ExerciseRun $exerciseRun): static
    {
        $this->exerciseRun = $exerciseRun;

        return $this;
    }
}
