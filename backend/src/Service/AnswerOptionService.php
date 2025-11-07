<?php
namespace App\Service;


use App\Entity\AnswerOption;
use App\Entity\TestQuestion;
use App\Repository\AnswerOptionRepository;
use App\Repository\TestQuestionRepository;

class AnswerOptionService
{
    private AnswerOptionRepository $answerOptionRepository;
    private TestQuestionRepository $testQuestionRepository;

    public function __construct(AnswerOptionRepository $answerOptionRepository,  TestQuestionRepository $testQuestionRepository)
    {
        $this->answerOptionRepository = $answerOptionRepository;
        $this->testQuestionRepository = $testQuestionRepository;
    }

    public function createAnswerOption(
        string $text,
        bool $isCorrect,
        int $test_question_id
    ):AnswerOption
    {
        $answerOption = new AnswerOption();
        $answerOption->setText($text);
        $answerOption->setIsCorrect($isCorrect);

        $testQuestion = $this->testQuestionRepository->findOneBy(['id' => $test_question_id, 'isActive' => true]);
        if ($testQuestion===null){
            throw new \DomainException("test question not found");
        }
        $answerOption->setTestQuestion($testQuestion);
        $this->answerOptionRepository->save($answerOption);
        return $answerOption;
    }
    //тот же метод создания только без flush. Используется в создании упражнения сразу с вопросами и вариантами ответа
    public function createAnswerOptionRaw(
        string $text,
        bool $isCorrect,
        int $test_question_id
    ):AnswerOption
    {
        $answerOption = new AnswerOption();
        $answerOption->setText($text);
        $answerOption->setIsCorrect($isCorrect);

        $testQuestion = $this->testQuestionRepository->findOneBy(['id' => $test_question_id, 'isActive' => true]);
        if ($testQuestion===null){
            throw new \DomainException("test question not found");
        }
        $answerOption->setTestQuestion($testQuestion);
        $this->answerOptionRepository->save($answerOption);
        return $answerOption;
    }
    public function createPackAnswerOptions(array $data, int $test_question_id): array
    {
        $answerOptions = [];
        foreach ($data as $answerOptionDry) {
            $answerOption = $this->createAnswerOptionRaw($answerOptionDry['text'], $answerOptionDry['is_correct'], $test_question_id);
            $answerOptions[] = $answerOption;
        }
        return $answerOptions;
    }

    public function updateAnswerOption(AnswerOption $answerOption, array $data):AnswerOption
    {
        if (isset($data['text']) && !empty(trim($data['text']))){
            $answerOption->setText($data['text']);
        }
        if (isset($data['is_correct']) && !empty(trim($data['is_correct']))){
            $answerOption->setIsCorrect($data['is_correct']);
        }
        if (isset($data['test_question_id']) && !empty(trim($data['test_question_id']))){
            $answerOption->setTestQuestion($data['test_question_id']);
        }
        $this->answerOptionRepository->update($answerOption);
        return $answerOption;
    }

    public function deleteAnswerOption(AnswerOption $answerOption):void
    {
        $this->answerOptionRepository->delete($answerOption);
    }

    //Здесь нет makeInactive, поскольку у сущности нет поля isActive

    public function getAllAnswerOptionsByTestQuestionId(int $testQuestionId):array
    {
        return $this->answerOptionRepository->findBy(['testQuestion' => $testQuestionId]);
    }

    public function getAllCorrectAnswerOptionsByTestQuestion(TestQuestion $testQuestion): array
    {
        return $this->answerOptionRepository->findBy(['testQuestion' => $testQuestion, 'isCorrect' => true]);
    }

}
