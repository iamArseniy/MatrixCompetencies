<?php
namespace App\Command;
class CreateNewVersionExerciseCommand
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $description,
        public readonly string $type,
        public readonly bool $published,
        public readonly int $creatorUserId,
        public readonly int $previousVersionExerciseId,
        public readonly array $questions
    ) {
        $this->validateName($name);
        $this->validateType($type);
    }

    private function validateName(string $name): void
    {
        if (trim($name) === '') {
            throw new \InvalidArgumentException('Exercise name cannot be empty or whitespace');
        }

        if (strlen($name) > 255) {
            throw new \InvalidArgumentException('Exercise name cannot be longer than 255 characters');
        }
    }

    private function validateType(string $type): void
    {
        if (!in_array($type, ['TEST', 'TASK'], true)) {
            throw new \InvalidArgumentException('Type must be "TEST" or "TASK"');
        }
    }
}
