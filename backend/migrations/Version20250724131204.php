<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250724131204 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE answer_option (id SERIAL NOT NULL, test_question_id INT NOT NULL, text TEXT NOT NULL, is_correct BOOLEAN NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_A87F3A1741594D01 ON answer_option (test_question_id)');
        $this->addSql('CREATE TABLE competency (id SERIAL NOT NULL, competency_group_id INT NOT NULL, name VARCHAR(255) NOT NULL, description TEXT DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, is_active BOOLEAN NOT NULL, type VARCHAR(255) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_80D5343018693948 ON competency (competency_group_id)');
        $this->addSql('COMMENT ON COLUMN competency.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE competency_group (id SERIAL NOT NULL, name VARCHAR(255) NOT NULL, description TEXT DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, is_active BOOLEAN NOT NULL, PRIMARY KEY(id))');
        $this->addSql('COMMENT ON COLUMN competency_group.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE department (id SERIAL NOT NULL, lead_id INT NOT NULL, name VARCHAR(255) NOT NULL, description TEXT DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, is_active BOOLEAN NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_CD1DE18A55458D ON department (lead_id)');
        $this->addSql('COMMENT ON COLUMN department.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE department_competency_group (id SERIAL NOT NULL, department_id INT NOT NULL, competency_group_id INT NOT NULL, is_active BOOLEAN NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_6075F675AE80F5DF ON department_competency_group (department_id)');
        $this->addSql('CREATE INDEX IDX_6075F67518693948 ON department_competency_group (competency_group_id)');
        $this->addSql('CREATE TABLE exercise (id SERIAL NOT NULL, creator_user_id INT NOT NULL, skill_id INT NOT NULL, first_exercise_id INT DEFAULT NULL, name VARCHAR(255) NOT NULL, description TEXT DEFAULT NULL, type VARCHAR(255) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, max_score INT NOT NULL, version INT NOT NULL, is_active BOOLEAN NOT NULL, published BOOLEAN NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_AEDAD51C29FC6AE1 ON exercise (creator_user_id)');
        $this->addSql('CREATE INDEX IDX_AEDAD51C5585C142 ON exercise (skill_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_AEDAD51C77C198D8 ON exercise (first_exercise_id)');
        $this->addSql('COMMENT ON COLUMN exercise.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE exercise_run (id SERIAL NOT NULL, exercise_id INT NOT NULL, employee_id INT NOT NULL, started_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, ended_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, status VARCHAR(255) NOT NULL, score DOUBLE PRECISION NOT NULL, comment TEXT DEFAULT NULL, result_score DOUBLE PRECISION DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_C62901BCE934951A ON exercise_run (exercise_id)');
        $this->addSql('CREATE INDEX IDX_C62901BC8C03F15C ON exercise_run (employee_id)');
        $this->addSql('COMMENT ON COLUMN exercise_run.started_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN exercise_run.ended_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE exercise_test_question (id SERIAL NOT NULL, exercise_id INT NOT NULL, test_question_id INT NOT NULL, is_active BOOLEAN NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_61CC42C1E934951A ON exercise_test_question (exercise_id)');
        $this->addSql('CREATE INDEX IDX_61CC42C141594D01 ON exercise_test_question (test_question_id)');
        $this->addSql('CREATE TABLE refresh_token (id SERIAL NOT NULL, refresh_token VARCHAR(128) NOT NULL, username VARCHAR(255) NOT NULL, valid TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_C74F2195C74F2195 ON refresh_token (refresh_token)');
        $this->addSql('CREATE TABLE response (id SERIAL NOT NULL, exercise_run_id INT NOT NULL, test_question_id INT NOT NULL, score DOUBLE PRECISION NOT NULL, answers JSON NOT NULL, input_answer TEXT DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, comment TEXT DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_3E7B0BFBF1AC6BAF ON response (exercise_run_id)');
        $this->addSql('CREATE INDEX IDX_3E7B0BFB41594D01 ON response (test_question_id)');
        $this->addSql('COMMENT ON COLUMN response.updated_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE skill (id SERIAL NOT NULL, competency_id INT NOT NULL, name VARCHAR(255) NOT NULL, description TEXT DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, is_active BOOLEAN NOT NULL, priority INT NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_5E3DE477FB9F58C ON skill (competency_id)');
        $this->addSql('COMMENT ON COLUMN skill.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE tag (id SERIAL NOT NULL, tag VARCHAR(255) NOT NULL, description TEXT DEFAULT NULL, is_active BOOLEAN NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE task_question (id SERIAL NOT NULL, exercise_id INT NOT NULL, text TEXT NOT NULL, hint TEXT DEFAULT NULL, is_active BOOLEAN NOT NULL, image TEXT DEFAULT NULL, name VARCHAR(255) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_F637A302E934951A ON task_question (exercise_id)');
        $this->addSql('CREATE TABLE task_response (id SERIAL NOT NULL, exercise_run_id INT NOT NULL, task_question_id INT NOT NULL, user_answer TEXT NOT NULL, score DOUBLE PRECISION NOT NULL, comment TEXT DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_7EBBE1B7F1AC6BAF ON task_response (exercise_run_id)');
        $this->addSql('CREATE INDEX IDX_7EBBE1B758525B8D ON task_response (task_question_id)');
        $this->addSql('COMMENT ON COLUMN task_response.updated_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE test_question (id SERIAL NOT NULL, skill_id INT DEFAULT NULL, text TEXT NOT NULL, hint TEXT DEFAULT NULL, count_rights INT NOT NULL, type VARCHAR(255) NOT NULL, is_active BOOLEAN NOT NULL, image TEXT DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_239442185585C142 ON test_question (skill_id)');
        $this->addSql('CREATE TABLE "user" (id SERIAL NOT NULL, department_id INT DEFAULT NULL, first_name VARCHAR(255) NOT NULL, last_name VARCHAR(255) NOT NULL, patronymic VARCHAR(255) DEFAULT NULL, email VARCHAR(255) NOT NULL, position VARCHAR(255) NOT NULL, password VARCHAR(255) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, roles JSON NOT NULL, image TEXT DEFAULT NULL, is_active BOOLEAN NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_8D93D649AE80F5DF ON "user" (department_id)');
        $this->addSql('COMMENT ON COLUMN "user".created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE user_competency_score (id SERIAL NOT NULL, employee_id INT NOT NULL, competency_id INT NOT NULL, score DOUBLE PRECISION NOT NULL, lead_mark_average DOUBLE PRECISION DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_65D0D2D08C03F15C ON user_competency_score (employee_id)');
        $this->addSql('CREATE INDEX IDX_65D0D2D0FB9F58C ON user_competency_score (competency_id)');
        $this->addSql('CREATE TABLE user_skill_score (id SERIAL NOT NULL, employee_id INT NOT NULL, skill_id INT NOT NULL, score DOUBLE PRECISION NOT NULL, user_mark DOUBLE PRECISION NOT NULL, lead_mark DOUBLE PRECISION NOT NULL, lead_mark_comment TEXT DEFAULT NULL, is_user_mark_accepted BOOLEAN DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_BEAA6DF88C03F15C ON user_skill_score (employee_id)');
        $this->addSql('CREATE INDEX IDX_BEAA6DF85585C142 ON user_skill_score (skill_id)');
        $this->addSql('CREATE TABLE user_tag (id SERIAL NOT NULL, tag_id INT NOT NULL, employee_id INT NOT NULL, is_active BOOLEAN DEFAULT true NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_E89FD608BAD26311 ON user_tag (tag_id)');
        $this->addSql('CREATE INDEX IDX_E89FD6088C03F15C ON user_tag (employee_id)');
        $this->addSql('CREATE TABLE messenger_messages (id BIGSERIAL NOT NULL, body TEXT NOT NULL, headers TEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, available_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, delivered_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_75EA56E0FB7336F0 ON messenger_messages (queue_name)');
        $this->addSql('CREATE INDEX IDX_75EA56E0E3BD61CE ON messenger_messages (available_at)');
        $this->addSql('CREATE INDEX IDX_75EA56E016BA31DB ON messenger_messages (delivered_at)');
        $this->addSql('COMMENT ON COLUMN messenger_messages.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN messenger_messages.available_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN messenger_messages.delivered_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE OR REPLACE FUNCTION notify_messenger_messages() RETURNS TRIGGER AS $$
            BEGIN
                PERFORM pg_notify(\'messenger_messages\', NEW.queue_name::text);
                RETURN NEW;
            END;
        $$ LANGUAGE plpgsql;');
        $this->addSql('DROP TRIGGER IF EXISTS notify_trigger ON messenger_messages;');
        $this->addSql('CREATE TRIGGER notify_trigger AFTER INSERT OR UPDATE ON messenger_messages FOR EACH ROW EXECUTE PROCEDURE notify_messenger_messages();');
        $this->addSql('ALTER TABLE answer_option ADD CONSTRAINT FK_A87F3A1741594D01 FOREIGN KEY (test_question_id) REFERENCES test_question (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE competency ADD CONSTRAINT FK_80D5343018693948 FOREIGN KEY (competency_group_id) REFERENCES competency_group (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE department ADD CONSTRAINT FK_CD1DE18A55458D FOREIGN KEY (lead_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE department_competency_group ADD CONSTRAINT FK_6075F675AE80F5DF FOREIGN KEY (department_id) REFERENCES department (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE department_competency_group ADD CONSTRAINT FK_6075F67518693948 FOREIGN KEY (competency_group_id) REFERENCES competency_group (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE exercise ADD CONSTRAINT FK_AEDAD51C29FC6AE1 FOREIGN KEY (creator_user_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE exercise ADD CONSTRAINT FK_AEDAD51C5585C142 FOREIGN KEY (skill_id) REFERENCES skill (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE exercise ADD CONSTRAINT FK_AEDAD51C77C198D8 FOREIGN KEY (first_exercise_id) REFERENCES exercise (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE exercise_run ADD CONSTRAINT FK_C62901BCE934951A FOREIGN KEY (exercise_id) REFERENCES exercise (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE exercise_run ADD CONSTRAINT FK_C62901BC8C03F15C FOREIGN KEY (employee_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE exercise_test_question ADD CONSTRAINT FK_61CC42C1E934951A FOREIGN KEY (exercise_id) REFERENCES exercise (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE exercise_test_question ADD CONSTRAINT FK_61CC42C141594D01 FOREIGN KEY (test_question_id) REFERENCES test_question (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE response ADD CONSTRAINT FK_3E7B0BFBF1AC6BAF FOREIGN KEY (exercise_run_id) REFERENCES exercise_run (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE response ADD CONSTRAINT FK_3E7B0BFB41594D01 FOREIGN KEY (test_question_id) REFERENCES test_question (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE skill ADD CONSTRAINT FK_5E3DE477FB9F58C FOREIGN KEY (competency_id) REFERENCES competency (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE task_question ADD CONSTRAINT FK_F637A302E934951A FOREIGN KEY (exercise_id) REFERENCES exercise (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE task_response ADD CONSTRAINT FK_7EBBE1B7F1AC6BAF FOREIGN KEY (exercise_run_id) REFERENCES exercise_run (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE task_response ADD CONSTRAINT FK_7EBBE1B758525B8D FOREIGN KEY (task_question_id) REFERENCES task_question (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE test_question ADD CONSTRAINT FK_239442185585C142 FOREIGN KEY (skill_id) REFERENCES skill (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE "user" ADD CONSTRAINT FK_8D93D649AE80F5DF FOREIGN KEY (department_id) REFERENCES department (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_competency_score ADD CONSTRAINT FK_65D0D2D08C03F15C FOREIGN KEY (employee_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_competency_score ADD CONSTRAINT FK_65D0D2D0FB9F58C FOREIGN KEY (competency_id) REFERENCES competency (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_skill_score ADD CONSTRAINT FK_BEAA6DF88C03F15C FOREIGN KEY (employee_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_skill_score ADD CONSTRAINT FK_BEAA6DF85585C142 FOREIGN KEY (skill_id) REFERENCES skill (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_tag ADD CONSTRAINT FK_E89FD608BAD26311 FOREIGN KEY (tag_id) REFERENCES tag (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_tag ADD CONSTRAINT FK_E89FD6088C03F15C FOREIGN KEY (employee_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE answer_option DROP CONSTRAINT FK_A87F3A1741594D01');
        $this->addSql('ALTER TABLE competency DROP CONSTRAINT FK_80D5343018693948');
        $this->addSql('ALTER TABLE department DROP CONSTRAINT FK_CD1DE18A55458D');
        $this->addSql('ALTER TABLE department_competency_group DROP CONSTRAINT FK_6075F675AE80F5DF');
        $this->addSql('ALTER TABLE department_competency_group DROP CONSTRAINT FK_6075F67518693948');
        $this->addSql('ALTER TABLE exercise DROP CONSTRAINT FK_AEDAD51C29FC6AE1');
        $this->addSql('ALTER TABLE exercise DROP CONSTRAINT FK_AEDAD51C5585C142');
        $this->addSql('ALTER TABLE exercise DROP CONSTRAINT FK_AEDAD51C77C198D8');
        $this->addSql('ALTER TABLE exercise_run DROP CONSTRAINT FK_C62901BCE934951A');
        $this->addSql('ALTER TABLE exercise_run DROP CONSTRAINT FK_C62901BC8C03F15C');
        $this->addSql('ALTER TABLE exercise_test_question DROP CONSTRAINT FK_61CC42C1E934951A');
        $this->addSql('ALTER TABLE exercise_test_question DROP CONSTRAINT FK_61CC42C141594D01');
        $this->addSql('ALTER TABLE response DROP CONSTRAINT FK_3E7B0BFBF1AC6BAF');
        $this->addSql('ALTER TABLE response DROP CONSTRAINT FK_3E7B0BFB41594D01');
        $this->addSql('ALTER TABLE skill DROP CONSTRAINT FK_5E3DE477FB9F58C');
        $this->addSql('ALTER TABLE task_question DROP CONSTRAINT FK_F637A302E934951A');
        $this->addSql('ALTER TABLE task_response DROP CONSTRAINT FK_7EBBE1B7F1AC6BAF');
        $this->addSql('ALTER TABLE task_response DROP CONSTRAINT FK_7EBBE1B758525B8D');
        $this->addSql('ALTER TABLE test_question DROP CONSTRAINT FK_239442185585C142');
        $this->addSql('ALTER TABLE "user" DROP CONSTRAINT FK_8D93D649AE80F5DF');
        $this->addSql('ALTER TABLE user_competency_score DROP CONSTRAINT FK_65D0D2D08C03F15C');
        $this->addSql('ALTER TABLE user_competency_score DROP CONSTRAINT FK_65D0D2D0FB9F58C');
        $this->addSql('ALTER TABLE user_skill_score DROP CONSTRAINT FK_BEAA6DF88C03F15C');
        $this->addSql('ALTER TABLE user_skill_score DROP CONSTRAINT FK_BEAA6DF85585C142');
        $this->addSql('ALTER TABLE user_tag DROP CONSTRAINT FK_E89FD608BAD26311');
        $this->addSql('ALTER TABLE user_tag DROP CONSTRAINT FK_E89FD6088C03F15C');
        $this->addSql('DROP TABLE answer_option');
        $this->addSql('DROP TABLE competency');
        $this->addSql('DROP TABLE competency_group');
        $this->addSql('DROP TABLE department');
        $this->addSql('DROP TABLE department_competency_group');
        $this->addSql('DROP TABLE exercise');
        $this->addSql('DROP TABLE exercise_run');
        $this->addSql('DROP TABLE exercise_test_question');
        $this->addSql('DROP TABLE refresh_token');
        $this->addSql('DROP TABLE response');
        $this->addSql('DROP TABLE skill');
        $this->addSql('DROP TABLE tag');
        $this->addSql('DROP TABLE task_question');
        $this->addSql('DROP TABLE task_response');
        $this->addSql('DROP TABLE test_question');
        $this->addSql('DROP TABLE "user"');
        $this->addSql('DROP TABLE user_competency_score');
        $this->addSql('DROP TABLE user_skill_score');
        $this->addSql('DROP TABLE user_tag');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
