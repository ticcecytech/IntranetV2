<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230329185106 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE newspaper CHANGE title title LONGTEXT NOT NULL, CHANGE content content LONGTEXT NOT NULL, CHANGE main_image main_image LONGTEXT NOT NULL');
        $this->addSql('ALTER TABLE newspaper_images CHANGE document_base64 document_base64 LONGTEXT DEFAULT NULL, CHANGE document_server_route document_server_route LONGTEXT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE newspaper CHANGE title title VARCHAR(255) NOT NULL, CHANGE content content VARCHAR(255) NOT NULL, CHANGE main_image main_image VARCHAR(800) NOT NULL');
        $this->addSql('ALTER TABLE newspaper_images CHANGE document_base64 document_base64 VARCHAR(255) DEFAULT NULL, CHANGE document_server_route document_server_route VARCHAR(255) DEFAULT NULL');
    }
}
