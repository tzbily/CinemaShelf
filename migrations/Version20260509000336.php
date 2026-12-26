<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260509000336 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__movie_review AS SELECT id, title, director, genre, rating, watch_type, poster_ur1, review_text, watched_at, created_at FROM movie_review');
        $this->addSql('DROP TABLE movie_review');
        $this->addSql('CREATE TABLE movie_review (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(255) NOT NULL, director VARCHAR(255) DEFAULT NULL, genre VARCHAR(255) DEFAULT NULL, rating INTEGER NOT NULL, watch_type VARCHAR(255) NOT NULL, poster_ur1 VARCHAR(255) DEFAULT NULL, review_text CLOB NOT NULL, watched_at DATE DEFAULT NULL, created_at DATETIME NOT NULL, user_id INTEGER NOT NULL, CONSTRAINT FK_80841CB3A76ED395 FOREIGN KEY (user_id) REFERENCES user (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO movie_review (id, title, director, genre, rating, watch_type, poster_ur1, review_text, watched_at, created_at) SELECT id, title, director, genre, rating, watch_type, poster_ur1, review_text, watched_at, created_at FROM __temp__movie_review');
        $this->addSql('DROP TABLE __temp__movie_review');
        $this->addSql('CREATE INDEX IDX_80841CB3A76ED395 ON movie_review (user_id)');
        $this->addSql('ALTER TABLE user ADD COLUMN is_verified BOOLEAN NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__movie_review AS SELECT id, title, director, genre, rating, watch_type, poster_ur1, review_text, watched_at, created_at FROM movie_review');
        $this->addSql('DROP TABLE movie_review');
        $this->addSql('CREATE TABLE movie_review (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(255) NOT NULL, director VARCHAR(255) DEFAULT NULL, genre VARCHAR(255) DEFAULT NULL, rating INTEGER NOT NULL, watch_type VARCHAR(255) NOT NULL, poster_ur1 VARCHAR(255) DEFAULT NULL, review_text CLOB NOT NULL, watched_at DATE DEFAULT NULL, created_at DATETIME NOT NULL)');
        $this->addSql('INSERT INTO movie_review (id, title, director, genre, rating, watch_type, poster_ur1, review_text, watched_at, created_at) SELECT id, title, director, genre, rating, watch_type, poster_ur1, review_text, watched_at, created_at FROM __temp__movie_review');
        $this->addSql('DROP TABLE __temp__movie_review');
        $this->addSql('CREATE TEMPORARY TABLE __temp__user AS SELECT id, email, roles, password FROM user');
        $this->addSql('DROP TABLE user');
        $this->addSql('CREATE TABLE user (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles CLOB NOT NULL, password VARCHAR(255) NOT NULL)');
        $this->addSql('INSERT INTO user (id, email, roles, password) SELECT id, email, roles, password FROM __temp__user');
        $this->addSql('DROP TABLE __temp__user');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL ON user (email)');
    }
}
