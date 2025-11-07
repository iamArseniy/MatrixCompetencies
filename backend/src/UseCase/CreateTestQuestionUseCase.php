<?php

namespace App\UseCase;


use App\Command\CreateTestQuestionCommand;
use App\Entity\TestQuestion;
use App\Service\AnswerOptionService;
use App\Service\TestQuestionService;
use Doctrine\ORM\EntityManagerInterface;

class CreateTestQuestionUseCase
{
    private EntityManagerInterface $em;
    private TestQuestionService $testQuestionService;
    private AnswerOptionService $answerOptionService;

    public
    function __construct(
        EntityManagerInterface $em,
        TestQuestionService         $testQuestionService,
        AnswerOptionService         $answerOptionService
    )
    {
        $this->em = $em;
        $this->testQuestionService = $testQuestionService;
        $this->answerOptionService = $answerOptionService;
    }

    public
    function execute(CreateTestQuestionCommand $createTestQuestionCommand): TestQuestion
    {
        return $this->em->wrapInTransaction(function () use ($createTestQuestionCommand) {
            $testQuestion = $this->testQuestionService->createTestQuestion($createTestQuestionCommand);
            $this->em->persist($testQuestion);
            $this->em->flush();
            $testQuestionId = $testQuestion->getId();
            $answerOptions = $this->answerOptionService->createPackAnswerOptions($createTestQuestionCommand->answerOptionsDryData, $testQuestionId);

            foreach ($answerOptions as $answerOption) {
                $testQuestion->addAnswerOption($answerOption);
            }
            return $testQuestion;
        });
    }
}

