<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251013175500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create user_favorite_series table for favorite series functionality';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE user_favorite_series (user_id INT NOT NULL, serie_id INT NOT NULL, INDEX IDX_FAVORITES_USER (user_id), INDEX IDX_FAVORITES_SERIE (serie_id), PRIMARY KEY(user_id, serie_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE user_favorite_series ADD CONSTRAINT FK_FAVORITES_USER_ID FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_favorite_series ADD CONSTRAINT FK_FAVORITES_SERIE_ID FOREIGN KEY (serie_id) REFERENCES serie (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE user_favorite_series DROP FOREIGN KEY FK_FAVORITES_USER_ID');
        $this->addSql('ALTER TABLE user_favorite_series DROP FOREIGN KEY FK_FAVORITES_SERIE_ID');
        $this->addSql('DROP TABLE user_favorite_series');
    }
}
