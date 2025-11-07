<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use App\Entity\Tag;
use App\Service\TagService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\SerializerInterface;

class TagController extends AbstractController
{

    #[Route('/api/tags', name: 'get_all_tag', methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getAllTags(Request $request, TagService $tagService, SerializerInterface $serializer): JsonResponse
    {
        $tags = $tagService->getAllActiveTags($request);
        $json = $serializer->serialize($tags, 'json', [
            'groups' => ['tag:read']
        ]);

        return new JsonResponse($json,Response::HTTP_OK, [], true);
    }

    #[Route('/api/tags/no-pagination', name: 'get_all_tag_no_pagination', methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getAllTagsWithoutPagination(TagService $tagService, SerializerInterface $serializer): JsonResponse
    {
        $tags = $tagService->getAllActiveTagsWithoutPagination();
        $json = $serializer->serialize($tags, 'json', [
            'groups' => ['tag:read']
        ]);

        return new JsonResponse($json,Response::HTTP_OK, [], true);
    }


    #[Route('/api/tags/{id}', name: 'get_by_id_tag',requirements: ['id' => '\d+'], methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getTagById(int $id,TagService $tagService, SerializerInterface $serializer): Response
    {
        try {
            $tag = $tagService->getTagById($id);
        } catch (NotFoundHttpException $exception) {
            return new JsonResponse([
                'message' => $exception->getMessage()],
                Response::HTTP_NOT_FOUND
            );
        }
        $json = $serializer->serialize($tag, 'json', ['groups' => ['tag:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/tags/create', name: 'create_tag', methods: ['POST'])]
    #[IsGranted('ROLE_LEAD')]
    public function createTag(Request $request, TagService $tagService, SerializerInterface $serializer): Response
    {
        $dto = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }
        if (empty(trim($dto['name']))) {
            return new JsonResponse(
                ['message' => 'Tag name cannot be empty'],
                Response::HTTP_BAD_REQUEST
            );
        }

        try {
            $tag = $tagService->createTag($dto);
        } catch (\InvalidArgumentException $e) {
            return new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }

        $json = $serializer->serialize($tag, 'json', ['groups' => ['tag:read']]);
        return new JsonResponse($json, Response::HTTP_CREATED, [], true);
    }

    #[Route('/api/tags/update/{id}', name: 'update_tag',requirements: ['id' => '\d+'], methods: ['PUT'])]
    #[IsGranted('ROLE_LEAD')]
    public function updateTag(int $id, Request $request, TagService $tagService, SerializerInterface $serializer): Response
    {
        try {
            $tag = $tagService->getTagById($id);
        } catch (NotFoundHttpException $exception) {
            return new JsonResponse(['message' => $exception->getMessage()], Response::HTTP_NOT_FOUND);
        }

        $dto = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }
        try {
            $updated = $tagService->updateTag($tag, $dto);
        } catch (\InvalidArgumentException $e) {
            return new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }

        $json = $serializer->serialize($updated, 'json', ['groups' => ['tag:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/tags/delete/{id}', name: 'delete_tag',requirements: ['id' => '\d+'], methods: ['DELETE'])]
    #[IsGranted('ROLE_LEAD')]
    public function deleteTag(int $id, TagService $tagService): Response
    {
        try {
            $tag = $tagService->getTagById($id);
        } catch (NotFoundHttpException $exception) {
            return new JsonResponse([
                'message' => $exception->getMessage()],
                Response::HTTP_NOT_FOUND
            );
        }

        $tagService->makeInactiveTag($tag);
        return new JsonResponse(['message' => 'Tag deleted'], Response::HTTP_OK,[]);
    }
}
