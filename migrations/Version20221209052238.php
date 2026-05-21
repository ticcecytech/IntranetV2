<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20221209052238 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE contract_commentary (id INT AUTO_INCREMENT NOT NULL, user_id VARCHAR(255) DEFAULT NULL, contract_id VARCHAR(255) DEFAULT NULL, content VARCHAR(2000) DEFAULT NULL, post_date DATETIME DEFAULT NULL, INDEX IDX_5EDB3E3A76ED395 (user_id), INDEX IDX_5EDB3E32576E0FD (contract_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE contract_commentary ADD CONSTRAINT FK_5EDB3E3A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE contract_commentary ADD CONSTRAINT FK_5EDB3E32576E0FD FOREIGN KEY (contract_id) REFERENCES contracts (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contract_commentary DROP FOREIGN KEY FK_5EDB3E3A76ED395');
        $this->addSql('ALTER TABLE contract_commentary DROP FOREIGN KEY FK_5EDB3E32576E0FD');
        $this->addSql('DROP TABLE contract_commentary');
    }
}
