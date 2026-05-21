<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20221204044116 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE school (id VARCHAR(255) NOT NULL, employee_director_id VARCHAR(255) DEFAULT NULL, name VARCHAR(255) NOT NULL, address VARCHAR(800) DEFAULT NULL, type VARCHAR(255) DEFAULT NULL, school_number VARCHAR(500) DEFAULT NULL, foundation_date DATE DEFAULT NULL, status VARCHAR(255) DEFAULT NULL, active TINYINT(1) DEFAULT NULL, UNIQUE INDEX UNIQ_F99EDABB8B9721B (employee_director_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE school ADD CONSTRAINT FK_F99EDABB8B9721B FOREIGN KEY (employee_director_id) REFERENCES employee (id)');
        $this->addSql('ALTER TABLE employee ADD school_id VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE employee ADD CONSTRAINT FK_5D9F75A1C32A47EE FOREIGN KEY (school_id) REFERENCES school (id)');
        $this->addSql('CREATE INDEX IDX_5D9F75A1C32A47EE ON employee (school_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE employee DROP FOREIGN KEY FK_5D9F75A1C32A47EE');
        $this->addSql('ALTER TABLE school DROP FOREIGN KEY FK_F99EDABB8B9721B');
        $this->addSql('DROP TABLE school');
        $this->addSql('DROP INDEX IDX_5D9F75A1C32A47EE ON employee');
        $this->addSql('ALTER TABLE employee DROP school_id');
    }
}
