<?php

namespace App\Entity;

use App\Repository\UserSkillScoreRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: UserSkillScoreRepository::class)]
class UserSkillScore
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['userSkillScore:read','skillScoresForUser:read'])]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['userSkillScore:read','skillScoresForUser:read'])]
    private ?float $score = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['userSkillScore:read','skillScoresForUser:read'])]
    private ?float $userMark = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['userSkillScore:read','skillScoresForUser:read'])]
    private ?float $leadMark = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['userSkillScore:read','skillScoresForUser:read'])]
    private ?string $leadMarkComment = null;

    #[ORM\ManyToOne(inversedBy: 'userSkillScores')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['userSkillScore:read'])]
    private ?User $employee = null;

    #[ORM\ManyToOne(inversedBy: 'userSkillScores')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['skillScoresForUser:read', 'userSkillScore:read'])]
    private ?Skill $skill = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['userSkillScore:read','skillScoresForUser:read'])]
    private ?bool $isUserMarkAccepted = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE,nullable: true)]
    private ?\DateTimeImmutable $acceptedAt = null;
    #[ORM\Column(nullable: true)]
    #[Groups(['userSkillScore:read'])]
    private ?\DateTimeImmutable $userMarkSetAt = null;
    #[ORM\Column(nullable: true)]
    private ?bool $dynamics = null;

    #[ORM\Column(nullable: true)]
    private ?bool $manualDynamics = null;

    public function setUserMarkSetAt(?\DateTimeImmutable $dateTime): self
    {
        $this->userMarkSetAt = $dateTime;
        return $this;
    }

    public function getUserMarkSetAt(): ?string
    {
        return $this->userMarkSetAt?->format('d-m-Y');
    }

    public function getAcceptedAt(): ?\DateTimeImmutable
    {
        return $this->acceptedAt;
    }

    public function setAcceptedAt(?\DateTimeImmutable $acceptedAt): static
    {
        $this->acceptedAt = $acceptedAt;
        return $this;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getScore(): ?float
    {
        return $this->score;
    }

    public function setScore(?float $score): static
    {
        $this->score = $score;

        return $this;
    }

    public function getUserMark(): ?float
    {
        return $this->userMark;
    }

    public function setUserMark(?float $userMark): static
    {
        $this->userMark = $userMark;

        return $this;
    }

    public function getLeadMark(): ?float
    {
        return $this->leadMark;
    }

    public function setLeadMark(?float $leadMark): static
    {
        $this->leadMark = $leadMark;

        return $this;
    }

    public function getLeadMarkComment(): ?string
    {
        return $this->leadMarkComment;
    }

    public function setLeadMarkComment(?string $leadMarkComment): static
    {
        $this->leadMarkComment = $leadMarkComment;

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

    public function getSkill(): ?Skill
    {
        return $this->skill;
    }

    public function setSkill(?Skill $skill): static
    {
        $this->skill = $skill;

        return $this;
    }

    public function isUserMarkAccepted(): ?bool
    {
        return $this->isUserMarkAccepted;
    }

    public function setIsUserMarkAccepted(bool $isUserMarkAccepted): static
    {
        $this->isUserMarkAccepted = $isUserMarkAccepted;

        return $this;
    }

    public function isDynamics(): ?bool
    {
        return $this->dynamics;
    }

    public function setDynamics(?bool $dynamics): static
    {
        $this->dynamics = $dynamics;

        return $this;
    }

    public function isManualDynamics(): ?bool
    {
        return $this->manualDynamics;
    }

    public function setManualDynamics(?bool $manualDynamics): static
    {
        $this->manualDynamics = $manualDynamics;

        return $this;
    }
}
