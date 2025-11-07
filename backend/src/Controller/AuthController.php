<?php

namespace App\Controller;

use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

class AuthController extends AbstractController
{
    #[Route('/api/auth/login', name: 'api_login')]
    public function login(#[CurrentUser] $user, JWTTokenManagerInterface $jwtManager): Response
    {
        if (null === $user) {
            return new JsonResponse(['message' => 'Missing or invalid credentials'], Response::HTTP_UNAUTHORIZED);
        }
        return new JsonResponse([
            'token' => $jwtManager->create($user),
        ]);
    }
}
