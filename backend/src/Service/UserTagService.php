<?php

namespace App\Service;

use App\Entity\UserTag;
use App\Repository\TagRepository;
use App\Repository\UserRepository;
use App\Repository\UserTagRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UserTagService
{
    private UserTagRepository $userTagRepository;
    private UserRepository $userRepository;

    private TagRepository $tagRepository;

    public function __construct(UserTagRepository $userTagRepository, UserRepository $userRepository, TagRepository $tagRepository)
    {
        $this->userTagRepository = $userTagRepository;
        $this->userRepository = $userRepository;
        $this->tagRepository = $tagRepository;
    }
    public function getUserTag(int $userId, int $tagId)
    {}

    public function makeInactiveUserTag(int $userId, int $tagId): void
    {
        $userTag = $this->userTagRepository->findByUserIdAndTagId($userId, $tagId);

        if (!$userTag) {
            throw new \DomainException("UserTag not found for user $userId and tag $tagId");
        }

        $userTag->setIsActive(false);
        $this->userTagRepository->update($userTag);
    }

    public function addUserTag(int $userId, int $tagId): string
    {
        $user = $this->userRepository->find($userId);
        $tag = $this->tagRepository->find($tagId);

        if (!$user || !$tag) {
            throw new \DomainException('User or Tag not found');
        }

        if (!$tag->isActive()) {
            throw new \DomainException('Cannot assign inactive tag to user');
        }

        $existingUserTag = $this->userTagRepository->findOneBy([
            'employee' => $user,
            'tag' => $tag
        ]);

        if ($existingUserTag) {
            if ($existingUserTag->isActive()) {
                throw new \DomainException('User already has this tag assigned');
            } else {
                if ($tag->isActive()) {
                    $existingUserTag->setIsActive(true);
                    $this->userTagRepository->save($existingUserTag);
                    return 'User tag reactivated successfully';
                } else {
                    throw new \DomainException('Cannot reactivate user tag when tag is inactive');
                }
            }
        }

        $userTag = new UserTag();
        $userTag->setEmployee($user);
        $userTag->setTag($tag);
        $userTag->setIsActive(true);

        $this->userTagRepository->save($userTag);
        return 'User tag added successfully';
    }


    public function updateUserTag(UserTag $userTag, array $data): UserTag
    {
        $this->userTagRepository->update($userTag);
        return $userTag;
    }

}
