<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230105211841 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE employee ADD address_street VARCHAR(800) DEFAULT NULL, ADD address_division VARCHAR(800) DEFAULT NULL, ADD address_number VARCHAR(255) DEFAULT NULL, ADD address_zip_code VARCHAR(800) DEFAULT NULL, ADD city VARCHAR(800) DEFAULT NULL, ADD nationality VARCHAR(800) DEFAULT NULL, ADD marital_status VARCHAR(255) DEFAULT NULL, ADD rfc VARCHAR(255) DEFAULT NULL, ADD scholarship VARCHAR(800) DEFAULT NULL, ADD phone VARCHAR(255) DEFAULT NULL, ADD cellphone VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE employee DROP address_street, DROP address_division, DROP address_number, DROP address_zip_code, DROP city, DROP nationality, DROP marital_status, DROP rfc, DROP scholarship, DROP phone, DROP cellphone');
    }
}
