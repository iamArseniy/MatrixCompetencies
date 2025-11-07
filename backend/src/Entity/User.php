<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['user:read', 'department:read', 'exercise:read', 'notifications:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['user:read', 'department:read', 'exercise:read', 'notifications:read'])]
    private ?string $firstName = null;

    #[ORM\Column(length: 255)]
    #[Groups(['user:read', 'department:read', 'notifications:read'])]
    private ?string $lastName = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['user:read', 'department:read', 'notifications:read'])]
    private ?string $patronymic = null;

    #[ORM\Column(length: 255)]
    #[Groups(['user:read', 'department:read', 'notifications:read'])]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    #[Groups(['user:read', 'department:read'])]
    private ?string $position = null;

    #[ORM\Column(length: 255)]
    private ?string $password = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(type : "json")]
    #[Groups(['user:read', 'department:read'])]
    private array $roles = [];
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['user:read', 'department:read', 'notifications:read'])]
    private ?string $image = null;

    #[ORM\Column]
    private ?bool $isActive = null;

    #[ORM\ManyToOne(inversedBy: 'users')]
    #[Groups(['user:read'])]
    private ?Department $department = null;

    /**
     * @var Collection<int, Tag>
     */

    /**
     * @var Collection<int, UserSkillScore>
     */
    #[ORM\OneToMany(targetEntity: UserSkillScore::class, mappedBy: 'employee')]
    private Collection $userSkillScores;

    /**
     * @var Collection<int, UserCompetencyScore>
     */
    #[ORM\OneToMany(targetEntity: UserCompetencyScore::class, mappedBy: 'employee')]
    private Collection $userCompetencyScores;

    /**
     * @var Collection<int, Exercise>
     */
    #[ORM\OneToMany(targetEntity: Exercise::class, mappedBy: 'creatorUser')]
    private Collection $createdExercise;

    /**
     * @var Collection<int, ExerciseRun>
     */
    #[ORM\OneToMany(targetEntity: ExerciseRun::class, mappedBy: 'employee')]
    private Collection $exerciseRuns;

    /**
     * @var Collection<int, UserTag>
     */
    #[ORM\OneToMany(targetEntity: UserTag::class, mappedBy: 'employee')]
    private Collection $userTags;

    /**
     * @var Collection<int, TestRunNotification>
     */
    #[ORM\OneToMany(targetEntity: TestRunNotification::class, mappedBy: 'employee')]
    private Collection $testRunNotifications;


    public function __construct()
    {
        $this->userSkillScores = new ArrayCollection();
        $this->userCompetencyScores = new ArrayCollection();
        $this->createdExercise = new ArrayCollection();
        $this->exerciseRuns = new ArrayCollection();
        $this->userTags = new ArrayCollection();
        $this->testRunNotifications = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getFullName(): string
    {
        return $this->firstName . ' ' . $this->lastName . ' ' . $this->patronymic;
    }

    public function getPatronymic(): ?string
    {
        return $this->patronymic;
    }

    public function setPatronymic(?string $patronymic): static
    {
        $this->patronymic = $patronymic;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getPosition(): ?string
    {
        return $this->position;
    }

    public function setPosition(string $position): static
    {
        $this->position = $position;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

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

    public function getRoles(): array
    {
        $roles = $this->roles;
        return array_unique($roles);
    }

    public function setRoles(array $roles): self
    {
        $this->roles = $roles;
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

    /**
     * @return Collection<int, UserSkillScore>
     */
    public function getUserSkillScores(): Collection
    {
        return $this->userSkillScores;
    }

    public function addUserSkillScore(UserSkillScore $userSkillScore): static
    {
        if (!$this->userSkillScores->contains($userSkillScore)) {
            $this->userSkillScores->add($userSkillScore);
            $userSkillScore->setEmployee($this);
        }

        return $this;
    }

    public function removeUserSkillScore(UserSkillScore $userSkillScore): static
    {
        if ($this->userSkillScores->removeElement($userSkillScore)) {
            // set the owning side to null (unless already changed)
            if ($userSkillScore->getEmployee() === $this) {
                $userSkillScore->setEmployee(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, UserCompetencyScore>
     */
    public function getUserCompetencyScores(): Collection
    {
        return $this->userCompetencyScores;
    }

    public function addUserCompetencyScore(UserCompetencyScore $userCompetencyScore): static
    {
        if (!$this->userCompetencyScores->contains($userCompetencyScore)) {
            $this->userCompetencyScores->add($userCompetencyScore);
            $userCompetencyScore->setEmployee($this);
        }

        return $this;
    }

    public function removeUserCompetencyScore(UserCompetencyScore $userCompetencyScore): static
    {
        if ($this->userCompetencyScores->removeElement($userCompetencyScore)) {
            // set the owning side to null (unless already changed)
            if ($userCompetencyScore->getEmployee() === $this) {
                $userCompetencyScore->setEmployee(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Exercise>
     */
    public function getCreatedExercise(): Collection
    {
        return $this->createdExercise;
    }

    public function addCreatedTask(Exercise $createdTask): static
    {
        if (!$this->createdExercise->contains($createdTask)) {
            $this->createdExercise->add($createdTask);
            $createdTask->setCreatorUser($this);
        }

        return $this;
    }

    public function removeCreatedTask(Exercise $createdTask): static
    {
        if ($this->createdExercise->removeElement($createdTask)) {
            // set the owning side to null (unless already changed)
            if ($createdTask->getCreatorUser() === $this) {
                $createdTask->setCreatorUser(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ExerciseRun>
     */
    public function getExerciseRuns(): Collection
    {
        return $this->exerciseRuns;
    }

    public function addTaskRun(ExerciseRun $taskRun): static
    {
        if (!$this->exerciseRuns->contains($taskRun)) {
            $this->exerciseRuns->add($taskRun);
            $taskRun->setEmployee($this);
        }

        return $this;
    }

    public function removeTaskRun(ExerciseRun $taskRun): static
    {
        if ($this->exerciseRuns->removeElement($taskRun)) {
            // set the owning side to null (unless already changed)
            if ($taskRun->getEmployee() === $this) {
                $taskRun->setEmployee(null);
            }
        }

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

    public function isActive(): ?bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): static
    {
        $this->isActive = $isActive;

        return $this;
    }

    public function eraseCredentials(): void
    {
    }

    public function getUserIdentifier(): string
    {
        return $this->getEmail();
    }

    /**
     * @return Collection<int, UserTag>
     */
    public function getUserTags(): Collection
    {
        return $this->userTags;
    }

    public function addUserTag(UserTag $userTag): static
    {
        if (!$this->userTags->contains($userTag)) {
            $this->userTags->add($userTag);
            $userTag->setEmployee($this);
        }

        return $this;
    }

    public function removeUserTag(UserTag $userTag): static
    {
        if ($this->userTags->removeElement($userTag)) {
            // set the owning side to null (unless already changed)
            if ($userTag->getEmployee() === $this) {
                $userTag->setEmployee(null);
            }
        }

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
            $testRunNotification->setEmployee($this);
        }

        return $this;
    }

    public function removeTestRunNotification(TestRunNotification $testRunNotification): static
    {
        if ($this->testRunNotifications->removeElement($testRunNotification)) {
            // set the owning side to null (unless already changed)
            if ($testRunNotification->getEmployee() === $this) {
                $testRunNotification->setEmployee(null);
            }
        }

        return $this;
    }
}
