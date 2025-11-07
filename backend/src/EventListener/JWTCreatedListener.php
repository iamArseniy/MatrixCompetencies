<?php

namespace App\EventListener;

use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTCreatedEvent;

class JWTCreatedListener
{
    public function onJWTCreated(JWTCreatedEvent $event): void
    {
        $user = $event->getUser();

        $payload = $event->getData();
        unset($payload['roles']);
        $payload['roles'] = $user->getRoles();
        $payload['user_id'] = $user->getId();

        $event->setData($payload);
    }
}
