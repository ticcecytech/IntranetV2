<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20221208060623 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE contracts (id INT AUTO_INCREMENT NOT NULL, current_signer_id VARCHAR(255) DEFAULT NULL, employee_id VARCHAR(255) DEFAULT NULL, start_date DATETIME NOT NULL, end_date DATETIME NOT NULL, signers LONGTEXT NOT NULL COMMENT \'(DC2Type:array)\', status VARCHAR(255) NOT NULL, active TINYINT(1) DEFAULT NULL, is_processed TINYINT(1) DEFAULT NULL, INDEX IDX_950A9734EAE71CB (current_signer_id), INDEX IDX_950A9738C03F15C (employee_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE contracts ADD CONSTRAINT FK_950A9734EAE71CB FOREIGN KEY (current_signer_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE contracts ADD CONSTRAINT FK_950A9738C03F15C FOREIGN KEY (employee_id) REFERENCES employee (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contracts DROP FOREIGN KEY FK_950A9734EAE71CB');
        $this->addSql('ALTER TABLE contracts DROP FOREIGN KEY FK_950A9738C03F15C');
        $this->addSql('DROP TABLE contracts');
    }
}
