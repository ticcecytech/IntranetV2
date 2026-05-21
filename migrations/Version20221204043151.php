<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20221204043151 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE department (id VARCHAR(255) NOT NULL, name VARCHAR(255) NOT NULL, active TINYINT(1) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE employee (id VARCHAR(255) NOT NULL, user_id VARCHAR(255) DEFAULT NULL, department_id VARCHAR(255) DEFAULT NULL, job_position_id VARCHAR(255) DEFAULT NULL, name VARCHAR(255) NOT NULL, lastname VARCHAR(255) NOT NULL, mlastname VARCHAR(255) DEFAULT NULL, employee_number VARCHAR(255) NOT NULL, admission_date DATE DEFAULT NULL, curp VARCHAR(255) NOT NULL, active TINYINT(1) DEFAULT NULL, status VARCHAR(255) DEFAULT NULL, birthdate DATE DEFAULT NULL, address VARCHAR(800) DEFAULT NULL, UNIQUE INDEX UNIQ_5D9F75A1A76ED395 (user_id), INDEX IDX_5D9F75A1AE80F5DF (department_id), INDEX IDX_5D9F75A1BEE8350F (job_position_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE job_position (id VARCHAR(255) NOT NULL, job_position_depends_id VARCHAR(255) DEFAULT NULL, name VARCHAR(255) NOT NULL, active TINYINT(1) DEFAULT NULL, INDEX IDX_216B418E3A24A97C (job_position_depends_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE employee ADD CONSTRAINT FK_5D9F75A1A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE employee ADD CONSTRAINT FK_5D9F75A1AE80F5DF FOREIGN KEY (department_id) REFERENCES department (id)');
        $this->addSql('ALTER TABLE employee ADD CONSTRAINT FK_5D9F75A1BEE8350F FOREIGN KEY (job_position_id) REFERENCES job_position (id)');
        $this->addSql('ALTER TABLE job_position ADD CONSTRAINT FK_216B418E3A24A97C FOREIGN KEY (job_position_depends_id) REFERENCES job_position (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE employee DROP FOREIGN KEY FK_5D9F75A1A76ED395');
        $this->addSql('ALTER TABLE employee DROP FOREIGN KEY FK_5D9F75A1AE80F5DF');
        $this->addSql('ALTER TABLE employee DROP FOREIGN KEY FK_5D9F75A1BEE8350F');
        $this->addSql('ALTER TABLE job_position DROP FOREIGN KEY FK_216B418E3A24A97C');
        $this->addSql('DROP TABLE department');
        $this->addSql('DROP TABLE employee');
        $this->addSql('DROP TABLE job_position');
    }
}
