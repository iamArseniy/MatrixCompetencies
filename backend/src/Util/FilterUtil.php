<?php

namespace App\Util;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use Symfony\Component\HttpFoundation\Request;

class FilterUtil
{
    private string $paramPrefix;
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager, string $paramPrefix = 'filter')
    {
        $this->paramPrefix = $paramPrefix;
        $this->entityManager = $entityManager;
    }

    public function filter(Request $request, QueryBuilder $queryBuilder, array $allowedFields = []): void
    {
        $alias = $queryBuilder->getRootAliases()[0];
        $entity = $queryBuilder->getRootEntities()[0];

        if (empty($allowedFields)) {
            $allowedFields = $this->entityManager
                ->getClassMetadata($entity)
                ->getFieldNames();
        }

        $allParams = $request->query->all();
        $filters = $allParams[$this->paramPrefix] ?? null;

        if (!\is_array($filters)) {
            return;
        }

        foreach ($filters as $field => $value) {
            if($value === null || $value === "" || !in_array($field, $allowedFields, true)) {
                continue;
            }

            $param = 'filter_'. str_replace('.', '_', $field);
            $fieldName = str_contains($field, '.') ? $field : $alias . '.' . $field;

            if (is_string($value) && strpos($value, ',') !== false) {
                $valueArray = explode(',', $value);
                $queryBuilder
                    ->andWhere($fieldName . ' IN (:' . $param . ')')
                    ->setParameter($param, $valueArray);
            } else {
                $queryBuilder
                    ->andWhere($fieldName . ' = :' . $param)
                    ->setParameter($param, $value);
            }
        }
    }
}
