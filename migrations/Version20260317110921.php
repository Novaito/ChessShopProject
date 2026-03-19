<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260317110921 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE Countries (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(100) NOT NULL, code VARCHAR(2) NOT NULL, color VARCHAR(50) NOT NULL)');
        $this->addSql('CREATE TABLE Products (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, label VARCHAR(100) NOT NULL, unit_price DOUBLE PRECISION NOT NULL, stock INTEGER NOT NULL)');
        $this->addSql('DROP TABLE Users');
        $this->addSql('CREATE TABLE Users (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, login VARCHAR(180) NOT NULL, roles CLOB NOT NULL, password VARCHAR(255) NOT NULL, firstname VARCHAR(50) NOT NULL, lastname VARCHAR(100) NOT NULL, id_country INTEGER DEFAULT NULL, CONSTRAINT FK_D5428AED8DEE6016 FOREIGN KEY (id_country) REFERENCES Countries (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_LOGIN ON Users (login)');
        $this->addSql('CREATE INDEX IDX_D5428AED8DEE6016 ON Users (id_country)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE Countries');
        $this->addSql('DROP TABLE Products');
        $this->addSql('CREATE TEMPORARY TABLE __temp__Users AS SELECT id, login, roles, password FROM Users');
        $this->addSql('DROP TABLE Users');
        $this->addSql('CREATE TABLE Users (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, login VARCHAR(180) NOT NULL, roles CLOB NOT NULL, password VARCHAR(255) NOT NULL)');
        $this->addSql('INSERT INTO Users (id, login, roles, password) SELECT id, login, roles, password FROM __temp__Users');
        $this->addSql('DROP TABLE __temp__Users');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_LOGIN ON Users (login)');
    }
}
