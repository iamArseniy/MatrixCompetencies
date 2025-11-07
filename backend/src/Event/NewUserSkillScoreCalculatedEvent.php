<?php

namespace App\Event;

use App\Entity\Competency;
use App\Entity\Skill;
use App\Entity\User;
use Symfony\Contracts\EventDispatcher\Event;

class NewUserSkillScoreCalculatedEvent extends Event
{
    public const NAME = 'skill.score.calculated';
    protected User $user;
    protected Competency $competency;
    protected bool $isForManual;

    public function __construct(User $user, Competency $competency,  bool $isForManual)
    {
        $this->user = $user;
        $this->competency = $competency;
        $this->isForManual = $isForManual;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getCompetency(): Competency
    {
        return $this->competency;
    }

    public function isForManual(): bool
    {
        return $this->isForManual;
    }
}
