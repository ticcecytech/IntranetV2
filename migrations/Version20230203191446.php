<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230203191446 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE employee_teacher_position ADD job_position_id VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE employee_teacher_position ADD CONSTRAINT FK_96D1693BBEE8350F FOREIGN KEY (job_position_id) REFERENCES job_position (id)');
        $this->addSql('CREATE INDEX IDX_96D1693BBEE8350F ON employee_teacher_position (job_position_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE employee_teacher_position DROP FOREIGN KEY FK_96D1693BBEE8350F');
        $this->addSql('DROP INDEX IDX_96D1693BBEE8350F ON employee_teacher_position');
        $this->addSql('ALTER TABLE employee_teacher_position DROP job_position_id');
    }
}
