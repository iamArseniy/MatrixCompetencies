<?php

namespace App\Event;

use App\Entity\ExerciseRun;
use App\Entity\UserSkillScore;
use Symfony\Contracts\EventDispatcher\Event;

class NewExerciseScoreCalculatedEvent extends Event
{
    public const NAME = 'exercise.score.calculated';
    protected ExerciseRun $exerciseRun;
    protected UserSkillScore $userSkillScore;
    public function __construct(ExerciseRun $exerciseRun, UserSkillScore $userSkillScore)
    {
        $this->exerciseRun = $exerciseRun;
        $this->userSkillScore = $userSkillScore;
    }

    public function getExerciseRun(): ExerciseRun
    {
        return $this->exerciseRun;
    }

    public function getUserSkillScore(): UserSkillScore
    {
        return $this->userSkillScore;
    }
}
