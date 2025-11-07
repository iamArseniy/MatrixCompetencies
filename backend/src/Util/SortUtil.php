<?php
namespace App\Util;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use Symfony\Component\HttpFoundation\Request;

class SortUtil
{
    private EntityManagerInterface $em;
    private string                 $sortParam;
    private string                 $directionParam;

    public function __construct(
        EntityManagerInterface $em,
        string $sortParam      = 'sort',
        string $directionParam = 'direction'
    ) {
        $this->em             = $em;
        $this->sortParam      = $sortParam;
        $this->directionParam = $directionParam;
    }

    public function sort(Request $request, QueryBuilder $qb): void
    {
        if (!$request->query->has($this->sortParam)) {
            return;
        }

        $alias      = $qb->getRootAliases()[0];
        $entity     = $qb->getRootEntities()[0];
        $meta       = $this->em->getClassMetadata($entity);
        $fields     = $meta->getFieldNames();

        $rawSort    = (string)$request->query->get($this->sortParam);

        if (str_contains($rawSort, '.')) {
            $field = $rawSort;
        } else {
            $field = $alias . '.' . $rawSort;

            if (!in_array($rawSort, $fields, true)) {
                return;
            }
        }

        $rawDir     = strtoupper((string)$request->query->get($this->directionParam, 'ASC'));
        $direction  = $rawDir === 'DESC' ? 'DESC' : 'ASC';

        $qb->resetDQLPart('orderBy');
        $qb->orderBy($field, $direction);
    }
}
