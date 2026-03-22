<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260319134342 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__Countries AS SELECT id, name, code FROM Countries');
        $this->addSql('DROP TABLE Countries');
        $this->addSql('CREATE TABLE Countries (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(100) NOT NULL, code VARCHAR(2) NOT NULL)');
        $this->addSql('INSERT INTO Countries (id, name, code) SELECT id, name, code FROM __temp__Countries');
        $this->addSql('DROP TABLE __temp__Countries');
        $this->addSql('ALTER TABLE Products ADD COLUMN color VARCHAR(100) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE Countries ADD COLUMN color VARCHAR(50) NOT NULL');
        $this->addSql('CREATE TEMPORARY TABLE __temp__Products AS SELECT id, label, unit_price, stock FROM Products');
        $this->addSql('DROP TABLE Products');
        $this->addSql('CREATE TABLE Products (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, label VARCHAR(100) NOT NULL, unit_price DOUBLE PRECISION NOT NULL, stock INTEGER NOT NULL)');
        $this->addSql('INSERT INTO Products (id, label, unit_price, stock) SELECT id, label, unit_price, stock FROM __temp__Products');
        $this->addSql('DROP TABLE __temp__Products');
    }
}
