<?php

namespace App\Entity;

use App\Repository\DepartmentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: DepartmentRepository::class)]
class Department
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["department:read", 'departmentForUser:read', 'departmentForCG:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(["department:read", 'departmentForUser:read', 'departmentForCG:read'])]
    private ?string $name = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(["department:read"])]
    private ?string $description = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    /**
     * @var Collection<int, User>
     */
    #[ORM\OneToMany(targetEntity: User::class, mappedBy: 'department', fetch: 'EXTRA_LAZY')]
    #[Groups(["department:read"])]
    private Collection $users;

    #[ORM\OneToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups(["department:read"])]
    private ?user $lead = null;

    #[ORM\Column]
    private ?bool $isActive = null;

    /**
     * @var Collection<int, DepartmentCompetencyGroup>
     */
    #[ORM\OneToMany(targetEntity: DepartmentCompetencyGroup::class, mappedBy: 'department')]
    private Collection $departmentCompetencyGroups;

    #[ORM\Column(nullable: true)]
    #[Groups(["department:read"])]
    private ?int $usersCount = null;

    public function __construct()
    {
        $this->users = new ArrayCollection();
        $this->departmentCompetencyGroups = new ArrayCollection();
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

    /**
     * @return Collection<int, User>
     */
    public function getUsers(): Collection
    {
        return $this->users;
    }

    public function addUser(User $user): static
    {
        if (!$this->users->contains($user)) {
            $this->users->add($user);
            $user->setDepartment($this);
        }

        return $this;
    }

    public function removeUser(User $user): static
    {
        if ($this->users->removeElement($user)) {
            // set the owning side to null (unless already changed)
            if ($user->getDepartment() === $this) {
                $user->setDepartment(null);
            }
        }

        return $this;
    }

    public function getLead(): ?user
    {
        return $this->lead;
    }

    public function setLead(?user $lead): static
    {
        $this->lead = $lead;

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
            $departmentCompetencyGroup->setDepartment($this);
        }

        return $this;
    }

    public function removeDepartmentCompetencyGroup(DepartmentCompetencyGroup $departmentCompetencyGroup): static
    {
        if ($this->departmentCompetencyGroups->removeElement($departmentCompetencyGroup)) {
            // set the owning side to null (unless already changed)
            if ($departmentCompetencyGroup->getDepartment() === $this) {
                $departmentCompetencyGroup->setDepartment(null);
            }
        }

        return $this;
    }

    public function getUsersCount(): ?int
    {
        return $this->usersCount;
    }

    public function setUsersCount(): static
    {
        $this->usersCount = count($this->users);

        return $this;
    }
}
