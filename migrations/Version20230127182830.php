<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230127182830 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE employee_teacher_disciplinary_field CHANGE id id VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE employee_teacher_hour_category CHANGE id id VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE employee_teacher_position ADD employee_teacher_hour_category_id VARCHAR(255) DEFAULT NULL, CHANGE id id VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE employee_teacher_position ADD CONSTRAINT FK_96D1693B950189DE FOREIGN KEY (employee_teacher_hour_category_id) REFERENCES employee_teacher_hour_category (id)');
        $this->addSql('CREATE INDEX IDX_96D1693B950189DE ON employee_teacher_position (employee_teacher_hour_category_id)');
        $this->addSql('ALTER TABLE employee_teacher_swap CHANGE id id VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE employee_teacher_disciplinary_field CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE employee_teacher_hour_category CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE employee_teacher_position DROP FOREIGN KEY FK_96D1693B950189DE');
        $this->addSql('DROP INDEX IDX_96D1693B950189DE ON employee_teacher_position');
        $this->addSql('ALTER TABLE employee_teacher_position DROP employee_teacher_hour_category_id, CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE employee_teacher_swap CHANGE id id INT AUTO_INCREMENT NOT NULL');
    }
}
