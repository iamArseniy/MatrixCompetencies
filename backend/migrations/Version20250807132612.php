<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250807132612 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user_skill_score ALTER score DROP NOT NULL');
        $this->addSql('ALTER TABLE user_skill_score ALTER user_mark DROP NOT NULL');
        $this->addSql('ALTER TABLE user_skill_score ALTER lead_mark DROP NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE user_skill_score ALTER score SET NOT NULL');
        $this->addSql('ALTER TABLE user_skill_score ALTER user_mark SET NOT NULL');
        $this->addSql('ALTER TABLE user_skill_score ALTER lead_mark SET NOT NULL');
    }
}
