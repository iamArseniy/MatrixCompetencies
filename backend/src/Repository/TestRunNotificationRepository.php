<?php

namespace App\Repository;

use App\Entity\Department;
use App\Entity\TestRunNotification;
use App\Service\TestRunNotificationService;
use App\Util\FilterUtil;
use App\Util\PaginationUtil;
use App\Util\SortUtil;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;

/**
 * @extends ServiceEntityRepository<TestRunNotification>
 */
class TestRunNotificationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TestRunNotification::class);
    }

    public function save(TestRunNotification $testRunNotification): void
    {
        $this->getEntityManager()->persist($testRunNotification);
        $this->getEntityManager()->flush();
    }

    public function delete(TestRunNotification $testRunNotification): void
    {
        $this->getEntityManager()->remove($testRunNotification);
        $this->getEntityManager()->flush();
    }

    public function update(): void
    {
        $this->getEntityManager()->flush();
    }

    public function findAllUncheckedWithinFiveDays(): array
    {
        $fiveDaysAgo = (new \DateTime('-5 days'));
        return $this->createQueryBuilder('n')
            ->where('n.checked = false')
            ->andWhere('n.exerciseRunEndedAt > :fiveDaysAgo')
            ->setParameter('fiveDaysAgo', $fiveDaysAgo)
            ->getQuery()
            ->getResult();
    }

    public function findUncheckedWithinFiveDays(): QueryBuilder
    {
        return $this->createQueryBuilder('trn')
            ->leftJoin('trn.exerciseRun', 'er')
            ->leftJoin('er.exercise', 'e')
            ->where('trn.checked = false')
            ->andWhere('trn.endedAt >= :fiveDaysAgo')
            ->setParameter('fiveDaysAgo', new \DateTimeImmutable('-5 days'));
    }

    public function findUncheckedWithinFiveDaysForLead(Department $department): QueryBuilder
    {
        return $this->createQueryBuilder('trn')
            ->leftJoin('trn.exerciseRun', 'er')
            ->leftJoin('er.exercise', 'e')
            ->leftJoin('er.employee', 'u')
            ->where('trn.checked = false')
            ->andWhere('trn.endedAt >= :fiveDaysAgo')
            ->andWhere('u.department = :department')
            ->setParameter('fiveDaysAgo', new \DateTimeImmutable('-5 days'))
            ->setParameter('department', $department);
    }
}
