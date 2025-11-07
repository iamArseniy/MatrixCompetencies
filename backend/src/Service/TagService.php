<?php

namespace App\Service;

use App\Entity\Tag;
use App\Repository\TagRepository;
use App\Repository\UserTagRepository;
use App\Util\PaginationUtil;
use App\Util\SearchUtil;
use App\Util\SortUtil;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TagService
{
    private TagRepository $tagRepository;
    private UserTagRepository $userTagRepository;
    private PaginationUtil $paginationUtil;
    private SortUtil $sortUtil;
    private SearchUtil $searchUtil;

    public function __construct(TagRepository $tagRepository, UserTagRepository $userTagRepository, PaginationUtil $paginationUtil, SortUtil $sortUtil, SearchUtil $searchUtil)
    {
        $this->tagRepository = $tagRepository;
        $this->userTagRepository = $userTagRepository;
        $this->paginationUtil = $paginationUtil;
        $this->sortUtil = $sortUtil;
        $this->searchUtil = $searchUtil;
    }

    public function getAllTags(): array
    {
        return $this->tagRepository->findAll();

    }

    public function getTagById(int $id): Tag
    {
        $tag = $this->tagRepository->findOneBy(['id' => $id, 'isActive' => true]);
        if (!$tag) {
            throw new NotFoundHttpException("Tag $id not found");
        }
        return $tag;
    }

    public function createTag(array $data): Tag
    {
        if ($this->tagRepository->existsByTagName($data['name'])) {
            throw new \InvalidArgumentException('Tag name already exists');
        }
        $tag = new Tag();
        $tag->setName($data['name']);
        $tag->setDescription(trim($data['description'] ?? null));
        $tag->setIsActive(true);

        $this->tagRepository->save($tag);
        return $tag;
    }

    public function updateTag(Tag $tag, array $data): Tag
    {
        if (isset($data['name']) && $data['name'] !== $tag->getName()) {
            if ($this->tagRepository->existsByTagName($data['name'])) {
                throw new \InvalidArgumentException('Tag name already exists');
            }
            $tag->setName($data['name']);
        }
        if (isset($data['description'])) {
            $tag->setDescription($data['description'] ?? null);
        }
        $this->tagRepository->update($tag);
        return $tag;
    }


    public function makeInactiveTag(Tag $tag): void
    {
        $updatedTag = $this->tagRepository->find($tag->getId());
        $updatedTag->setIsActive(false);
        $this->tagRepository->update($updatedTag);

        $userTags = $this->userTagRepository->findBy(['tag' => $tag->getId()]);

        foreach ($userTags as $userTag) {
            $userTag->setIsActive(false);
            $this->userTagRepository->update($userTag);
        }
    }

    public function getAllActiveTags(Request $request): array
    {
        $qb = $this->tagRepository->createActiveTagsQueryBuilder();

        $this->searchUtil->search($request, $qb, [
            'name',
            'description',
        ]);

        $this->sortUtil->sort($request, $qb);

        return $this->paginationUtil->paginate($request, $qb);
    }

    public function getAllActiveTagsWithoutPagination(): array
    {
        return $this->tagRepository->findBy(['isActive' => true]);
    }

    public function findTagsByUserId(int $userId): array
    {
        return $this->tagRepository->findTagsByUserId($userId);
    }

    public function deleteTag(Tag $tag): void
    {
        $this->tagRepository->delete($tag);
    }
}
