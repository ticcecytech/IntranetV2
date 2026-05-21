<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230209220917 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE employee_teacher_swap_commentary (id VARCHAR(255) NOT NULL, employee_teacher_swap_id VARCHAR(255) DEFAULT NULL, content LONGTEXT NOT NULL, post_date DATE NOT NULL, INDEX IDX_4E3B5639D3DF317 (employee_teacher_swap_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE employee_teacher_swap_commentary ADD CONSTRAINT FK_4E3B5639D3DF317 FOREIGN KEY (employee_teacher_swap_id) REFERENCES employee_teacher_swap (id)');
        $this->addSql('ALTER TABLE employee_teacher_swap ADD employee_id VARCHAR(255) DEFAULT NULL, ADD school_origin_id VARCHAR(255) DEFAULT NULL, ADD school_destination_id VARCHAR(255) DEFAULT NULL, ADD desired_start_date DATE DEFAULT NULL, ADD invoice_number VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE employee_teacher_swap ADD CONSTRAINT FK_2A1AC9108C03F15C FOREIGN KEY (employee_id) REFERENCES employee (id)');
        $this->addSql('ALTER TABLE employee_teacher_swap ADD CONSTRAINT FK_2A1AC91027EDB071 FOREIGN KEY (school_origin_id) REFERENCES school (id)');
        $this->addSql('ALTER TABLE employee_teacher_swap ADD CONSTRAINT FK_2A1AC91040216E47 FOREIGN KEY (school_destination_id) REFERENCES school (id)');
        $this->addSql('CREATE INDEX IDX_2A1AC9108C03F15C ON employee_teacher_swap (employee_id)');
        $this->addSql('CREATE INDEX IDX_2A1AC91027EDB071 ON employee_teacher_swap (school_origin_id)');
        $this->addSql('CREATE INDEX IDX_2A1AC91040216E47 ON employee_teacher_swap (school_destination_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE employee_teacher_swap_commentary DROP FOREIGN KEY FK_4E3B5639D3DF317');
        $this->addSql('DROP TABLE employee_teacher_swap_commentary');
        $this->addSql('ALTER TABLE employee_teacher_swap DROP FOREIGN KEY FK_2A1AC9108C03F15C');
        $this->addSql('ALTER TABLE employee_teacher_swap DROP FOREIGN KEY FK_2A1AC91027EDB071');
        $this->addSql('ALTER TABLE employee_teacher_swap DROP FOREIGN KEY FK_2A1AC91040216E47');
        $this->addSql('DROP INDEX IDX_2A1AC9108C03F15C ON employee_teacher_swap');
        $this->addSql('DROP INDEX IDX_2A1AC91027EDB071 ON employee_teacher_swap');
        $this->addSql('DROP INDEX IDX_2A1AC91040216E47 ON employee_teacher_swap');
        $this->addSql('ALTER TABLE employee_teacher_swap DROP employee_id, DROP school_origin_id, DROP school_destination_id, DROP desired_start_date, DROP invoice_number');
    }
}
