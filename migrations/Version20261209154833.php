<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261209154833 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__interaction AS SELECT id, comment, user_id, post_id FROM interaction');
        $this->addSql('DROP TABLE interaction');
        $this->addSql('CREATE TABLE interaction (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, comment CLOB DEFAULT NULL, user_id INTEGER NOT NULL, post_id INTEGER NOT NULL, type VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, CONSTRAINT FK_378DFDA7A76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_378DFDA74B89032C FOREIGN KEY (post_id) REFERENCES post (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO interaction (id, comment, user_id, post_id) SELECT id, comment, user_id, post_id FROM __temp__interaction');
        $this->addSql('DROP TABLE __temp__interaction');
        $this->addSql('CREATE INDEX IDX_378DFDA74B89032C ON interaction (post_id)');
        $this->addSql('CREATE INDEX IDX_378DFDA7A76ED395 ON interaction (user_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__interaction AS SELECT id, comment, user_id, post_id FROM interaction');
        $this->addSql('DROP TABLE interaction');
        $this->addSql('CREATE TABLE interaction (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, comment CLOB DEFAULT NULL, user_id INTEGER NOT NULL, post_id INTEGER NOT NULL, user_favorite BOOLEAN DEFAULT NULL, CONSTRAINT FK_378DFDA7A76ED395 FOREIGN KEY (user_id) REFERENCES user (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_378DFDA74B89032C FOREIGN KEY (post_id) REFERENCES post (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO interaction (id, comment, user_id, post_id) SELECT id, comment, user_id, post_id FROM __temp__interaction');
        $this->addSql('DROP TABLE __temp__interaction');
        $this->addSql('CREATE INDEX IDX_378DFDA7A76ED395 ON interaction (user_id)');
        $this->addSql('CREATE INDEX IDX_378DFDA74B89032C ON interaction (post_id)');
    }
}
