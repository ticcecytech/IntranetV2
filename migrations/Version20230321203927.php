<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230321203927 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE newspaper (id VARCHAR(255) NOT NULL, user_id VARCHAR(255) DEFAULT NULL, title VARCHAR(255) NOT NULL, content VARCHAR(255) NOT NULL, main TINYINT(1) DEFAULT NULL, expiration TINYINT(1) DEFAULT NULL, expiration_start_date DATETIME DEFAULT NULL, expiration_end_date DATETIME DEFAULT NULL, type VARCHAR(255) NOT NULL, register_date DATETIME NOT NULL, active TINYINT(1) DEFAULT NULL, labels VARCHAR(800) DEFAULT NULL, likes INT DEFAULT NULL, dislikes INT DEFAULT NULL, INDEX IDX_C6E2E686A76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE newspaper_images (id VARCHAR(255) NOT NULL, newspaper_id VARCHAR(255) DEFAULT NULL, name VARCHAR(255) NOT NULL, document_base64 VARCHAR(255) DEFAULT NULL, document_server_route VARCHAR(255) DEFAULT NULL, post_date DATETIME NOT NULL, active TINYINT(1) DEFAULT NULL, INDEX IDX_33C55BDBC5D975FA (newspaper_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE newspaper ADD CONSTRAINT FK_C6E2E686A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE newspaper_images ADD CONSTRAINT FK_33C55BDBC5D975FA FOREIGN KEY (newspaper_id) REFERENCES newspaper (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE newspaper DROP FOREIGN KEY FK_C6E2E686A76ED395');
        $this->addSql('ALTER TABLE newspaper_images DROP FOREIGN KEY FK_33C55BDBC5D975FA');
        $this->addSql('DROP TABLE newspaper');
        $this->addSql('DROP TABLE newspaper_images');
    }
}
