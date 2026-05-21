<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20221209023445 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contracts ADD contract_catalog_id VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE contracts ADD CONSTRAINT FK_950A973D57DC7D5 FOREIGN KEY (contract_catalog_id) REFERENCES contract_catalog (id)');
        $this->addSql('CREATE INDEX IDX_950A973D57DC7D5 ON contracts (contract_catalog_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contracts DROP FOREIGN KEY FK_950A973D57DC7D5');
        $this->addSql('DROP INDEX IDX_950A973D57DC7D5 ON contracts');
        $this->addSql('ALTER TABLE contracts DROP contract_catalog_id');
    }
}
