<?php
namespace App\Util;

use Knp\Component\Pager\PaginatorInterface;
use Doctrine\ORM\QueryBuilder;
use Symfony\Component\HttpFoundation\Request;

class PaginationUtil
{
    private PaginatorInterface $paginator;
    private int                $maxPerPage;

    public function __construct(PaginatorInterface $paginator, int $maxPerPage = 100)
    {
        $this->paginator  = $paginator;
        $this->maxPerPage = $maxPerPage;
    }

    public function paginate(Request $request, QueryBuilder $qb): array
    {
        if (empty($qb->getDQLPart('orderBy'))) {
            $alias      = $qb->getRootAliases()[0];
            $rawDir     = strtoupper((string)$request->query->get('direction', 'ASC'));
            $direction  = $rawDir === 'DESC' ? 'DESC' : 'ASC';
            $qb->orderBy(sprintf('%s.id', $alias), $direction);
        }

        $pageRaw  = $request->query->getInt('page', 1);
        $page     = max(1, $pageRaw);

        $limitRaw = $request->query->getInt('limit', 10);
        $limit    = $limitRaw > 0
            ? min($limitRaw, $this->maxPerPage)
            : $this->maxPerPage;

        $pagination = $this->paginator->paginate($qb, $page, $limit);

        $totalItems = $pagination->getTotalItemCount();
        $totalPages = (int) ceil($totalItems / $limit);

        return [
            'items' => $pagination->getItems(),
            'meta'  => [
                'page'        => $page,
                'limit'       => $limit,
                'total_items' => $totalItems,
                'total_pages' => $totalPages,
            ],
        ];
    }

    public function paginateArray(array $items, Request $request): array {
        $currentPage = $request->query->getInt('page', 1);
        $limit = $request->query->getInt('limit', 10);
        $offset = ($currentPage - 1) * $limit;

        $paginatedItems = array_slice($items, $offset, $limit);
        $totalItems = count($items);

        $meta = [
            'page' => $currentPage,
            'limit' => $limit,
            'total_items' => $totalItems,
            'total_pages' => ceil($totalItems / $limit),
        ];

        return [
            'items' => $paginatedItems,
            'meta' => $meta,
        ];
    }

}
