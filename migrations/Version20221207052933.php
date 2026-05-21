<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20221207052933 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE school ADD employee_director_id VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE school ADD CONSTRAINT FK_F99EDABB8B9721B FOREIGN KEY (employee_director_id) REFERENCES employee (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_F99EDABB8B9721B ON school (employee_director_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE school DROP FOREIGN KEY FK_F99EDABB8B9721B');
        $this->addSql('DROP INDEX UNIQ_F99EDABB8B9721B ON school');
        $this->addSql('ALTER TABLE school DROP employee_director_id');
    }
}
