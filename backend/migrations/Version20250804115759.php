<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250804115759 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE competency ALTER competency_group_id DROP NOT NULL');
        $this->addSql('DROP INDEX idx_aedad51c77c198d8');
        $this->addSql('ALTER TABLE tag RENAME COLUMN tag TO name');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE tag RENAME COLUMN name TO tag');
        $this->addSql('ALTER TABLE competency ALTER competency_group_id SET NOT NULL');
        $this->addSql('CREATE INDEX idx_aedad51c77c198d8 ON exercise (first_exercise_id)');
    }
}
