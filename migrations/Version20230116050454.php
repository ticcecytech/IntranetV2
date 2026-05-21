<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230116050454 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE signers_category_user (signers_category_id VARCHAR(255) NOT NULL, user_id VARCHAR(255) NOT NULL, INDEX IDX_AA74E3201E441B9D (signers_category_id), INDEX IDX_AA74E320A76ED395 (user_id), PRIMARY KEY(signers_category_id, user_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE signers_category_user ADD CONSTRAINT FK_AA74E3201E441B9D FOREIGN KEY (signers_category_id) REFERENCES signers_category (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE signers_category_user ADD CONSTRAINT FK_AA74E320A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE signers_category_user DROP FOREIGN KEY FK_AA74E3201E441B9D');
        $this->addSql('ALTER TABLE signers_category_user DROP FOREIGN KEY FK_AA74E320A76ED395');
        $this->addSql('DROP TABLE signers_category_user');
    }
}
