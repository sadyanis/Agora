<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250519164525 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajoute un champ booléen ecoration_phase à la table azul_game';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE game_azul ADD decoration_phase BOOLEAN NOT NULL DEFAULT FALSE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE azul_game DROP COLUMN ecoration_phase');
    }
}
