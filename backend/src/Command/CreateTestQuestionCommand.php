<?php
namespace App\Command;

class CreateTestQuestionCommand
{
    public function __construct(
        public readonly string $text,
        public readonly ?string $hint,
        public readonly int $count_rights,
        public readonly string $type,
        public readonly ?string $image,
        public readonly int $skill_id,
        public readonly array $answerOptionsDryData
    )
    {}
}
