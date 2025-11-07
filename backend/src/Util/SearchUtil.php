<?php

namespace App\Util;


use Doctrine\ORM\QueryBuilder;
use Symfony\Component\HttpFoundation\Request;

class SearchUtil
{
    private string $paramName;

    public function __construct(string $paramName = 'search'){
        $this->paramName = $paramName;
    }

    public function search(Request $request, QueryBuilder $qb, array $defaultFields): void
    {
        $all = $request->query->all();
        if (!array_key_exists($this->paramName, $all)) {
            return;
        }

        $raw = $all[$this->paramName];

        if (is_string($raw)) {
            $q = trim($raw);
            if ($q === '') {
                return;
            }
            $fields = $defaultFields;
            $terms  = array_fill_keys($fields, $q);

        } elseif (is_array($raw)) {
            $terms = array_intersect_key($raw, array_flip($defaultFields));
            if (empty($terms)) {
                return;
            }
            $fields = array_keys($terms);

        } else {
            return;
        }

        $alias    = $qb->getRootAliases()[0];
        $orX      = $qb->expr()->orX();
        $params   = [];


        foreach ($fields as $field) {
            $paramName = 'search_' . $field;
            $orX->add($qb->expr()->like(
                $qb->expr()->lower($alias . '.' . $field),
                ':' . $paramName
            ));
            $params[$paramName] = '%' . mb_strtolower($terms[$field]) . '%';
        }

        $qb
            ->andWhere($orX);
        foreach ($params as $p => $v) {
            $qb->setParameter($p, $v);
        }
    }
}
