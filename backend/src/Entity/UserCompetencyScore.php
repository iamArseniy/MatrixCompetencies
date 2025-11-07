<?php

namespace App\Entity;

use App\Repository\UserCompetencyScoreRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: UserCompetencyScoreRepository::class)]
class UserCompetencyScore
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'float', nullable: true)]
    #[Groups(['competencyGroupForUser:read'])]
    private ?float $score = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['competencyGroupForUser:read'])]
    private ?float $leadMarkAverage = null;

    #[ORM\ManyToOne(inversedBy: 'userCompetencyScores')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $employee = null;

    #[ORM\ManyToOne(inversedBy: 'userCompetencyScores')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Competency $competency = null;

    #[ORM\Column(nullable: true)]
    private ?bool $dynamics = null;

    #[ORM\Column(nullable: true)]
    private ?bool $manualDynamics = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getScore(): ?float
    {
        return $this->score;
    }

    public function setScore(?int $score): static
    {
        $this->score = $score;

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

    public function getCompetency(): ?Competency
    {
        return $this->competency;
    }

    public function setCompetency(?Competency $competency): static
    {
        $this->competency = $competency;

        return $this;
    }

    public function getLeadMarkAverage(): ?float
    {
        return $this->leadMarkAverage;
    }

    public function setLeadMarkAverage(?float $leadMarkAverage): static
    {
        $this->leadMarkAverage = $leadMarkAverage;

        return $this;
    }

    public function isDynamicsGood(): ?bool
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
