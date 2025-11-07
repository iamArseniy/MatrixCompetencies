<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250811111552 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE test_run_notification (id SERIAL NOT NULL, employee_id INT NOT NULL, exercise_run_id INT NOT NULL, checked BOOLEAN NOT NULL, exercise_run_ended_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_2A534A6F8C03F15C ON test_run_notification (employee_id)');
        $this->addSql('CREATE INDEX IDX_2A534A6FF1AC6BAF ON test_run_notification (exercise_run_id)');
        $this->addSql('COMMENT ON COLUMN test_run_notification.exercise_run_ended_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE test_run_notification ADD CONSTRAINT FK_2A534A6F8C03F15C FOREIGN KEY (employee_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE test_run_notification ADD CONSTRAINT FK_2A534A6FF1AC6BAF FOREIGN KEY (exercise_run_id) REFERENCES exercise_run (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE exercise_run ALTER score DROP NOT NULL');
        $this->addSql('ALTER TABLE skill ALTER competency_id DROP NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE test_run_notification DROP CONSTRAINT FK_2A534A6F8C03F15C');
        $this->addSql('ALTER TABLE test_run_notification DROP CONSTRAINT FK_2A534A6FF1AC6BAF');
        $this->addSql('DROP TABLE test_run_notification');
        $this->addSql('ALTER TABLE exercise_run ALTER score SET NOT NULL');
        $this->addSql('ALTER TABLE skill ALTER competency_id SET NOT NULL');
    }
}
