<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260325231856 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE rel_asso_products_countries (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, id_product INTEGER NOT NULL, id_country INTEGER NOT NULL, CONSTRAINT FK_5C520061DD7ADDD FOREIGN KEY (id_product) REFERENCES Products (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_5C5200618DEE6016 FOREIGN KEY (id_country) REFERENCES Countries (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_5C520061DD7ADDD ON rel_asso_products_countries (id_product)');
        $this->addSql('CREATE INDEX IDX_5C5200618DEE6016 ON rel_asso_products_countries (id_country)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_5C520061DD7ADDD8DEE6016 ON rel_asso_products_countries (id_product, id_country)');
        // Modif à la main car la migration d'un not null ne peut pas fonctionner à cause du champs vide pour chaque ligne
        $this->addSql('DROP TABLE Users');
        // Ajout du champ >> birth_date not null <<
        $this->addSql('CREATE TABLE Users (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, login VARCHAR(180) NOT NULL, roles CLOB NOT NULL, password VARCHAR(255) NOT NULL, firstname VARCHAR(50) NOT NULL, lastname VARCHAR(100) NOT NULL, birth_date DATE NOT NULL, id_country INTEGER DEFAULT NULL, CONSTRAINT FK_D5428AED8DEE6016 FOREIGN KEY (id_country) REFERENCES Countries (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE rel_asso_products_countries');
        $this->addSql('CREATE TEMPORARY TABLE __temp__Users AS SELECT id, login, roles, password, firstname, lastname, id_country FROM Users');
        $this->addSql('DROP TABLE Users');
        $this->addSql('CREATE TABLE Users (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, login VARCHAR(180) NOT NULL, roles CLOB NOT NULL, password VARCHAR(255) NOT NULL, firstname VARCHAR(50) NOT NULL, lastname VARCHAR(100) NOT NULL, id_country INTEGER DEFAULT NULL, CONSTRAINT FK_D5428AED8DEE6016 FOREIGN KEY (id_country) REFERENCES Countries (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO Users (id, login, roles, password, firstname, lastname, id_country) SELECT id, login, roles, password, firstname, lastname, id_country FROM __temp__Users');
        $this->addSql('DROP TABLE __temp__Users');
        $this->addSql('CREATE INDEX IDX_D5428AED8DEE6016 ON Users (id_country)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_LOGIN ON Users (login)');
    }
}
