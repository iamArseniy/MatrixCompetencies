<?php

namespace App\Service;

use App\Entity\CompetencyGroup;
use App\Entity\Department;
use App\Entity\User;
use App\Enum\RoleType;
use App\Repository\DepartmentRepository;
use App\Repository\UserRepository;
use App\Util\ImageUploader;
use App\Util\PaginationUtil;
use App\Util\SearchUtil;
use App\Util\SortUtil;
use Doctrine\ORM\QueryBuilder;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserService
{
    private UserRepository $userRepository;
    private UserPasswordHasherInterface $passwordHasher;
    private DepartmentRepository $departmentRepository;
    private CompetencyService $competencyService;
    private CompetencyGroupService $competencyGroupService;
    private UserCompetencyScoreService $userCompetencyScoreService;
    private PaginationUtil $paginationUtil;
    private SearchUtil $searchUtil;
    private SortUtil $sortUtil;
    private readonly string $targetDirectory;
    private ImageUploader $imageUploader;

    public function __construct(UserRepository $userRepository, UserCompetencyScoreService $userCompetencyScoreService, CompetencyGroupService $competencyGroupService, CompetencyService $competencyService, UserPasswordHasherInterface $passwordHasher, DepartmentRepository $departmentRepository, PaginationUtil $paginationUtil, SortUtil $sortUtil, SearchUtil $searchUtil, ImageUploader $imageUploader, string $targetDirectory)
    {
        $this->userRepository = $userRepository;
        $this->passwordHasher = $passwordHasher;
        $this->departmentRepository = $departmentRepository;
        $this->paginationUtil = $paginationUtil;
        $this->sortUtil = $sortUtil;
        $this->searchUtil = $searchUtil;
        $this->imageUploader = $imageUploader;
        $this->targetDirectory = $targetDirectory;
        $this->competencyService = $competencyService;
        $this->competencyGroupService = $competencyGroupService;
        $this->userCompetencyScoreService = $userCompetencyScoreService;
    }

    public function createUser(
        string  $email,
        string  $password,
        string  $firstName,
        string  $lastName,
        ?string $patronymic,
        string  $role,
        ?string $position,
        ?string $department_id
    ): User
    {
        if ($this->userRepository->findOneBy(['email' => $email])) {
            throw new \DomainException('User with this email already exists');
        }
        $user = new User();
        $user->setEmail($email);
        $user->setPassword($this->passwordHasher->hashPassword($user, $password));
        if ($role == RoleType::ADMIN->value) {
            $user->setRoles([RoleType::ADMIN->value]);
        } else if ($role == RoleType::LEAD->value) {
            $user->setRoles([RoleType::LEAD->value]);
        } else if ($role == RoleType::EMPLOYEE->value) {
            $user->setRoles([RoleType::EMPLOYEE->value]);
        }
        $user->setFirstName($firstName);
        $user->setLastName($lastName);
        $user->setPatronymic($patronymic);
        $user->setPosition($position);
        $user->setCreatedAt(new \DateTimeImmutable());
        $user->setIsActive(true);
        if ($department_id !== null) {
            $department = $this->departmentRepository->findOneBy(['id' => $department_id]);
            if ($department === null) {
                throw new \DomainException('Department not found');
            } else {
                $user->setDepartment($department);
            }
        }
        $this->userRepository->save($user);
        return $user;
    }

    public function createPassword(): string
    {
        $permitted_chars = 'abcdefghijklmnopqrstuvwxyzQWERTYUIOPASDFGHJKLZXCVBNM1234567890';
        $pass = substr(str_shuffle($permitted_chars), 0, 10);
        return $pass;
    }

    public function getAllUsers(): array
    {
        return $this->userRepository->findAll();
    }

    public function getAllActiveUsers(Request $request): array
    {
        $qb = $this->userRepository->createActiveUserQueryBuilder();

        $this->searchUtil->search($request, $qb, [
            'firstName',
            'lastName',
            'patronymic',
            'email',
            'position',
        ]);

        $this->sortUtil->sort($request, $qb);

        return $this->paginationUtil->paginate($request, $qb);
    }

    public function getUserByEmail(string $email): ?User
    {
        return $this->userRepository->findOneBy(['email' => $email]);
    }

    public function getUserById(int $id): ?User
    {
        $user = $this->userRepository->findOneBy(['id' => $id, 'isActive' => true]);
        return $user;
    }

    public function getUsersWithoutDepartment(): array
    {
        $users = $this->userRepository->findBy(['isActive' => true, 'department' => null]);
        $employees = array_filter($users, function ($user) {
            return $user->getRoles() === [RoleType::EMPLOYEE->value];
        });
        return array_values($employees);
    }

    public function makeInactive(User $user): void
    {
        $user->setIsActive(false);
        $this->userRepository->save($user);
    }

    public function updateUser(User $user, array $data): User
    {
        if (isset($data['firstName']) && !empty(trim($data['firstName']))) {
            $user->setFirstname($data['firstName']);
        }

        if (isset($data['lastName']) && !empty(trim($data['lastName']))) {
            $user->setLastname($data['lastName']);
        }

        if (isset($data['position']) && !empty(trim($data['position']))) {
            $user->setPosition($data['position']);
        }
        if (isset($data['patronymic']) && !empty(trim($data['patronymic']))) {
            $user->setPatronymic($data['patronymic']);
        }
        if (isset($data['role']) && !empty(trim(($data['role'])))) {
            $this->updateRole($user, trim($data['role']));
        }
        if (array_key_exists('department', $data)) {
            $user->setDepartment($data['department']);
        }
        $this->userRepository->update($user);
        return $user;
    }

    public function updatePassword(User $user, string $password): void
    {
        $pass_len = mb_strlen($password);
        if ($pass_len >= 10 && $pass_len <= 20) {
            $user->setPassword($this->passwordHasher->hashPassword($user, $password));
            $this->userRepository->update($user);
        } else {
            throw new \DomainException("Wrong password length. It must be from 10 to 20 characters long.");
        }
    }

    public function updateRole(User $user, string $role): void
    {
        if ($role == RoleType::ADMIN->value) {
            $user->setRoles([RoleType::ADMIN->value]);
        } else if ($role == RoleType::LEAD->value) {
            $user->setRoles([RoleType::LEAD->value]);
        } else if ($role == RoleType::EMPLOYEE->value) {
            $user->setRoles([RoleType::EMPLOYEE->value]);
        }
        $this->userRepository->update($user);
    }

    public function deleteUser(User $user): void
    {
        $this->userRepository->delete($user);
    }

    public function getUsersByDepartment(Department $department): array
    {
        return $this->userRepository->findBy(['department' => $department, 'isActive' => true]);
    }

    public function uploadAvatar(User $user, UploadedFile $file): User
    {
        $path = $this->imageUploader->upload($file);

        $user->setImage($path);
        $this->userRepository->save($user);

        return $user;
    }

    public function detachAvatar(User $user): User
    {
        $imagePath = $user->getImage();

        if ($imagePath) {
            $filePath = $this->targetDirectory . '/' . basename($imagePath);
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            $user->setImage(null);
            $this->userRepository->save($user);
        }

        return $user;
    }


    public function getUsersByDepartmentId(int $departmentId, Request $request): array
    {
        $qb = $this->userRepository->createUsersByDepartmentQueryBuilder($departmentId);

        $this->searchUtil->search($request, $qb, [
            'firstName',
            'lastName',
            'patronymic',
            'email',
            'position',
        ]);

        $this->sortUtil->sort($request, $qb);

        return $this->paginationUtil->paginate($request, $qb);
    }

    public function getUserReport(User $user): array
    {
        $department = $user->getDepartment();
        $userInfo = ["fullName" => $user->getFirstName() . " " . $user->getLastName(),
            "email" => $user->getEmail(),
            "department" => $department ? $department->getName() : "Не указано",
            "position" => $user->getPosition() ?? "Не указано",
            "competency_groups" => []];
        $competencyGroups = $this->competencyGroupService->getUsersCompetencyGroups($user);
        foreach ($competencyGroups as $competencyGroup) {
            if (!$competencyGroup instanceof CompetencyGroup) {
                continue;
            }
            $groupName = $competencyGroup->getName();
            $userInfo["competency_groups"][$groupName] = [];
            $competencies = $this->competencyService->getCompetenciesByCompetencyGroup($competencyGroup);
            foreach ($competencies as $competency) {
                $userCompetencyScore = $this->userCompetencyScoreService->getUserCompetencyScoreByUserAndCompetency($user, $competency);
                $score = $userCompetencyScore?->getScore();
                $userInfo["competency_groups"][$groupName][$competency->getName()] = $score;
            }
        }
        return $userInfo;
    }

    public function isUserInSameDepartment(int $currentUserId, int $targetUserId): bool
    {
        $currentUser = $this->userRepository->find($currentUserId);
        $targetUser = $this->userRepository->find($targetUserId);

        if (!$currentUser || !$targetUser) {
            throw new \DomainException('One or both users not found');
        }

        return $currentUser->getDepartment() === $targetUser->getDepartment();
    }

    public function getUsersInSameDepartment(int $currentUserId, Request $request): array
    {
        $currentUser = $this->userRepository->find($currentUserId);

        if (!$currentUser) {
            throw new \DomainException('Current user not found');
        }

        $qb = $this->userRepository->createActiveUsersByDepartmentQueryBuilder($currentUser->getDepartment()->getId());

        $this->searchUtil->search($request, $qb, [
            'firstName',
            'lastName',
            'patronymic',
            'email',
            'position',
        ]);
        $this->sortUtil->sort($request, $qb);

        return $this->paginationUtil->paginate($request, $qb);
    }
}
