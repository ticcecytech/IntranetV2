<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230203190336 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE employee_teacher_hour_category DROP FOREIGN KEY FK_C73C4213BEE8350F');
        $this->addSql('DROP INDEX IDX_C73C4213BEE8350F ON employee_teacher_hour_category');
        $this->addSql('ALTER TABLE employee_teacher_hour_category DROP job_position_id');
        $this->addSql('ALTER TABLE employee_teacher_position DROP job_position_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE employee_teacher_hour_category ADD job_position_id VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE employee_teacher_hour_category ADD CONSTRAINT FK_C73C4213BEE8350F FOREIGN KEY (job_position_id) REFERENCES job_position (id)');
        $this->addSql('CREATE INDEX IDX_C73C4213BEE8350F ON employee_teacher_hour_category (job_position_id)');
        $this->addSql('ALTER TABLE employee_teacher_position ADD job_position_id VARCHAR(255) DEFAULT NULL');
    }
}
