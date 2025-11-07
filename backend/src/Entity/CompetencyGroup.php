<?php

namespace App\Entity;

use App\Repository\CompetencyGroupRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: CompetencyGroupRepository::class)]
class CompetencyGroup
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['competencyGroup:read', 'competencyGroupForUser:read', 'competency:read', 'department:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['competencyGroup:read','competencyGroupForUser:read', 'competency:read', 'department:read'])]
    private ?string $name = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['competencyGroup:read'])]
    private ?string $description = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column]
    private ?bool $isActive = null;

    /**
     * @var Collection<int, DepartmentCompetencyGroup>
     */
    #[ORM\OneToMany(targetEntity: DepartmentCompetencyGroup::class, mappedBy: 'competencyGroup')]
    private Collection $departmentCompetencyGroups;

    /**
     * @var Collection<int, Competency>
     */
    #[ORM\OneToMany(targetEntity: Competency::class, mappedBy: 'competencyGroup')]
    #[Groups(['competencyGroup:read','competencyGroupForUser:read'])]
    private Collection $competencies;

    public function __construct()
    {
        $this->departmentCompetencyGroups = new ArrayCollection();
        $this->competencies = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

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

    /**
     * @return Collection<int, DepartmentCompetencyGroup>
     */
    public function getDepartmentCompetencyGroups(): Collection
    {
        return $this->departmentCompetencyGroups;
    }

    public function addDepartmentCompetencyGroup(DepartmentCompetencyGroup $departmentCompetencyGroup): static
    {
        if (!$this->departmentCompetencyGroups->contains($departmentCompetencyGroup)) {
            $this->departmentCompetencyGroups->add($departmentCompetencyGroup);
            $departmentCompetencyGroup->setCompetencyGroup($this);
        }

        return $this;
    }

    public function removeDepartmentCompetencyGroup(DepartmentCompetencyGroup $departmentCompetencyGroup): static
    {
        if ($this->departmentCompetencyGroups->removeElement($departmentCompetencyGroup)) {
            // set the owning side to null (unless already changed)
            if ($departmentCompetencyGroup->getCompetencyGroup() === $this) {
                $departmentCompetencyGroup->setCompetencyGroup(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Competency>
     */
    public function getCompetencies(): Collection
    {
        return $this->competencies;
    }

    public function addCompetency(Competency $competency): static
    {
        if (!$this->competencies->contains($competency)) {
            $this->competencies->add($competency);
            $competency->setCompetencyGroup($this);
        }

        return $this;
    }

    public function removeCompetency(Competency $competency): static
    {
        if ($this->competencies->removeElement($competency)) {
            // set the owning side to null (unless already changed)
            if ($competency->getCompetencyGroup() === $this) {
                $competency->setCompetencyGroup(null);
            }
        }

        return $this;
    }
}
