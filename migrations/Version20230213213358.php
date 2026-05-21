<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230213213358 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE employee_teacher_swap_commentary ADD user_id VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE employee_teacher_swap_commentary ADD CONSTRAINT FK_4E3B563A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('CREATE INDEX IDX_4E3B563A76ED395 ON employee_teacher_swap_commentary (user_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE employee_teacher_swap_commentary DROP FOREIGN KEY FK_4E3B563A76ED395');
        $this->addSql('DROP INDEX IDX_4E3B563A76ED395 ON employee_teacher_swap_commentary');
        $this->addSql('ALTER TABLE employee_teacher_swap_commentary DROP user_id');
    }
}
