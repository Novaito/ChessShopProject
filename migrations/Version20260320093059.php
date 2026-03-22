<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260320093059 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE Cart (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, amount INTEGER NOT NULL, product_id INTEGER NOT NULL, user_id INTEGER NOT NULL, CONSTRAINT FK_AB9127894584665A FOREIGN KEY (product_id) REFERENCES Products (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_AB912789A76ED395 FOREIGN KEY (user_id) REFERENCES Users (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_AB9127894584665A ON Cart (product_id)');
        $this->addSql('CREATE INDEX IDX_AB912789A76ED395 ON Cart (user_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE Cart');
    }
}
