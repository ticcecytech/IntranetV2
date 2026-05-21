<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20221204231203 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE contract_catalog (id VARCHAR(255) NOT NULL, name VARCHAR(255) NOT NULL, active TINYINT(1) DEFAULT NULL, type VARCHAR(255) DEFAULT NULL, status VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE contract_employee (contract_id VARCHAR(255) NOT NULL, employee_id VARCHAR(255) NOT NULL, INDEX IDX_C8286E5E2576E0FD (contract_id), INDEX IDX_C8286E5E8C03F15C (employee_id), PRIMARY KEY(contract_id, employee_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE contract_employee ADD CONSTRAINT FK_C8286E5E2576E0FD FOREIGN KEY (contract_id) REFERENCES contract_catalog (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE contract_employee ADD CONSTRAINT FK_C8286E5E8C03F15C FOREIGN KEY (employee_id) REFERENCES employee (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contract_employee DROP FOREIGN KEY FK_C8286E5E2576E0FD');
        $this->addSql('ALTER TABLE contract_employee DROP FOREIGN KEY FK_C8286E5E8C03F15C');
        $this->addSql('DROP TABLE contract_catalog');
        $this->addSql('DROP TABLE contract_employee');
    }
}
