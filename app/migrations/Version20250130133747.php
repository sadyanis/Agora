<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250130133747 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE game_p4 (id INT NOT NULL, player_id1 INT NOT NULL, player_id2 INT DEFAULT NULL, launched TINYINT(1) NOT NULL, paused TINYINT(1) NOT NULL, game_name VARCHAR(255) NOT NULL, status TINYINT(1) NOT NULL, turn INT NOT NULL DEFAULT 1, winner INT, INDEX IDX_14E421E99529C607 (player_id1), INDEX IDX_14E421E9C2097BD (player_id2), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE grid_p4 (id INT NOT NULL, game_id INT NOT NULL, data JSON NOT NULL COMMENT \'(DC2Type:json)\', created_at DATETIME NOT NULL, INDEX IDX_DC9A9079E48FD905 (game_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE player_p4 (id INT NOT NULL, username VARCHAR(255) DEFAULT NULL, excluded TINYINT(1) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE game_p4 ADD CONSTRAINT FK_14E421E99529C607 FOREIGN KEY (player_id1) REFERENCES player_p4 (id)');
        $this->addSql('ALTER TABLE game_p4 ADD CONSTRAINT FK_14E421E9C2097BD FOREIGN KEY (player_id2) REFERENCES player_p4 (id)');
        $this->addSql('ALTER TABLE grid_p4 ADD CONSTRAINT FK_DC9A9079E48FD905 FOREIGN KEY (game_id) REFERENCES game_p4 (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE game_p4 DROP FOREIGN KEY FK_14E421E99529C607');
        $this->addSql('ALTER TABLE game_p4 DROP FOREIGN KEY FK_14E421E9C2097BD');
        $this->addSql('ALTER TABLE grid_p4 DROP FOREIGN KEY FK_DC9A9079E48FD905');
        $this->addSql('DROP TABLE game_p4');
        $this->addSql('DROP TABLE grid_p4');
        $this->addSql('DROP TABLE player_p4');
    }
}
