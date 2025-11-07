<?php

namespace App\Entity;

use App\Repository\DepartmentCompetencyGroupRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DepartmentCompetencyGroupRepository::class)]
class DepartmentCompetencyGroup
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?bool $isActive = null;

    #[ORM\ManyToOne(inversedBy: 'departmentCompetencyGroups')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Department $department = null;

    #[ORM\ManyToOne(inversedBy: 'departmentCompetencyGroups')]
    #[ORM\JoinColumn(nullable: false)]
    private ?CompetencyGroup $competencyGroup = null;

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

    public function getDepartment(): ?Department
    {
        return $this->department;
    }

    public function setDepartment(?Department $department): static
    {
        $this->department = $department;

        return $this;
    }

    public function getCompetencyGroup(): ?CompetencyGroup
    {
        return $this->competencyGroup;
    }

    public function setCompetencyGroup(?CompetencyGroup $competencyGroup): static
    {
        $this->competencyGroup = $competencyGroup;

        return $this;
    }
}
