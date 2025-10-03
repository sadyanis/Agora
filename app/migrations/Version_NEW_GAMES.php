<?php


declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class VersionNewGames extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->connection->insert('game', [
            'name' => 'Puissance4',
            'descr_rule' => 'C\'est le puissance4' ,
            'img_url' => 'images/puissance4.png',
            'label' => 'P4',
            'is_active' => true,
            'min_players' => 2,
            'max_players' => 2
        ]);

        $this->connection->insert('game', [
            'name' => 'Azul',
            'descr_rule' => 'C\'est le azul' ,
            'img_url' => 'images/azul_logo.png',
            'label' => 'AZL',
            'is_active' => true,
            'min_players' => 2,
            'max_players' => 4
        ]);

       

       
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs

    }
}
