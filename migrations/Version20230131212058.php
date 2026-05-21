<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230131212058 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contracts ADD teacher_disciplinary_field_id VARCHAR(255) DEFAULT NULL, ADD determinated_contract_start_date DATE DEFAULT NULL, ADD determinated_contract_end_date DATE DEFAULT NULL, ADD teacher_positions LONGTEXT DEFAULT NULL COMMENT \'(DC2Type:array)\'');
        $this->addSql('ALTER TABLE contracts ADD CONSTRAINT FK_950A9735390EB78 FOREIGN KEY (teacher_disciplinary_field_id) REFERENCES employee_teacher_disciplinary_field (id)');
        $this->addSql('CREATE INDEX IDX_950A9735390EB78 ON contracts (teacher_disciplinary_field_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contracts DROP FOREIGN KEY FK_950A9735390EB78');
        $this->addSql('DROP INDEX IDX_950A9735390EB78 ON contracts');
        $this->addSql('ALTER TABLE contracts DROP teacher_disciplinary_field_id, DROP determinated_contract_start_date, DROP determinated_contract_end_date, DROP teacher_positions');
    }
}
