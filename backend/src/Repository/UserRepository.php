<?php

namespace App\Repository;

use App\Entity\User;
use App\Enum\RoleType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Query\ResultSetMapping;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    public function save(User $user): void
    {
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }

    public function delete(User $user): void
    {
        $this->getEntityManager()->remove($user);
        $this->getEntityManager()->flush();
    }

    public function update(User $user): void
    {
        $this->getEntityManager()->flush();
    }

    public function createActiveUserQueryBuilder(): QueryBuilder
    {
        return $this->createQueryBuilder('user')
            ->andWhere('user.isActive = true');
    }

    public function createUsersByDepartmentQueryBuilder(int $departmentId): QueryBuilder
    {
        return $this->createQueryBuilder('u')
            ->where('u.department = :departmentId')
            ->andWhere('u.isActive = true')
            ->setParameter('departmentId', $departmentId);
    }

    public function createActiveUsersByDepartmentQueryBuilder(int $departmentId): QueryBuilder
    {
        return $this->createQueryBuilder('u')
            ->where('u.department = :departmentId')
            ->andWhere('u.isActive = true')
            ->setParameter('departmentId', $departmentId);
    }

}
