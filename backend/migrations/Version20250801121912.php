<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250801121912 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Remove unique constraint from first_exercise_id and create regular index';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('DROP INDEX UNIQ_AEDAD51C77C198D8');

        $this->addSql('CREATE INDEX IDX_AEDAD51C77C198D8 ON exercise (first_exercise_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP INDEX IDX_AEDAD51C77C198D8');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_AEDAD51C77C198D8 ON exercise (first_exercise_id)');
    }
}
