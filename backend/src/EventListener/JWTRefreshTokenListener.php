<?php

namespace App\EventListener;

use Symfony\Component\HttpFoundation\RequestStack;
use App\Entity\RefreshToken;
use Doctrine\ORM\EntityManagerInterface;
use Gesdinet\JWTRefreshTokenBundle\Model\RefreshTokenManagerInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Event\AuthenticationSuccessEvent;
use Symfony\Component\Security\Core\User\UserInterface;

class JWTRefreshTokenListener
{
    private RefreshTokenManagerInterface $refreshTokenManager;

    private EntityManagerInterface $entityManager;

    private RequestStack $requestStack;

    public function __construct(RefreshTokenManagerInterface $refreshTokenManager, EntityManagerInterface $entityManager, RequestStack $requestStack)
    {
        $this->refreshTokenManager = $refreshTokenManager;
        $this->entityManager = $entityManager;
        $this->requestStack = $requestStack;
    }

    public function onAuthenticationSuccessResponse(AuthenticationSuccessEvent $event): void
    {
        $user = $event->getUser();

        $request = $this->requestStack->getCurrentRequest();

        if (!($user instanceof UserInterface)) {
            return;
        }

        if($request && $request->getPathInfo() === "/api/auth/login") {
            $email = $user->getUserIdentifier();

            $tokens = $this->entityManager->getRepository(RefreshToken::class)->findBy(['username' => $email]);
            if ($tokens) {
                foreach ($tokens as $token) {
                    $this->refreshTokenManager->delete($token);
                }

                $this->entityManager->flush();
            }

            $data = $event->getData();

            $department = $user->getDepartment();

            $data['user'] = [
                'id' => $user->getId(),
                'email' => $user->getEmail(),
                'firstName' => $user->getFirstName(),
                'lastName' => $user->getLastName(),
                'patronymic' => $user->getPatronymic(),
                'position' => $user->getPosition(),
                'image' => $user->getImage(),
                'roles' => $user->getRoles()
            ];
            if ($department !== null) {
                $data['user']['department'] =  [
                    'id' => $department->getId(),
                    'name' => $department->getName()
                ];
            } else {
                $data['user']['department'] =  null;
            }
            $event->setData($data);
        }
//        elseif($request && $request->getPathInfo() === "/api/auth/refresh") {
//            $email = $user->getUserIdentifier();
//
//            $tokens = $this->entityManager->getRepository(RefreshToken::class)->findBy(['username' => $email]);
//            if ($tokens) {
//                foreach ($tokens as $token) {
//                    $this->refreshTokenManager->delete($token);
//                }
//
//                $this->entityManager->flush();
//            }
//        }
    }
}
