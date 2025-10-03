<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250311154524 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE game_azul (id INT NOT NULL, launched TINYINT(1) NOT NULL, paused TINYINT(1) NOT NULL, game_name VARCHAR(255) NOT NULL, bag JSON NOT NULL COMMENT \'(DC2Type:json)\', center JSON NOT NULL COMMENT \'(DC2Type:json)\', box JSON NOT NULL COMMENT \'(DC2Type:json)\', tile_layings JSON NOT NULL COMMENT \'(DC2Type:json)\', winner INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE personal_board_azul (id INT AUTO_INCREMENT NOT NULL, help_id INT DEFAULT NULL, player_id INT DEFAULT NULL, wall JSON NOT NULL COMMENT \'(DC2Type:json)\', pattern_line JSON NOT NULL COMMENT \'(DC2Type:json)\', floor_line JSON NOT NULL COMMENT \'(DC2Type:json)\', UNIQUE INDEX UNIQ_77B2FCBFD3F165E7 (help_id), UNIQUE INDEX UNIQ_77B2FCBF99E6F5DF (player_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE player_azul (id INT NOT NULL, game_azul_id INT DEFAULT NULL, username VARCHAR(255) DEFAULT NULL, turn_of_player TINYINT(1) DEFAULT NULL, score INT NOT NULL, excluded TINYINT(1) NOT NULL, INDEX IDX_4FEE520F5614F281 (game_azul_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE personal_board_azul ADD CONSTRAINT FK_77B2FCBFD3F165E7 FOREIGN KEY (help_id) REFERENCES help (id)');
        $this->addSql('ALTER TABLE personal_board_azul ADD CONSTRAINT FK_77B2FCBF99E6F5DF FOREIGN KEY (player_id) REFERENCES player_azul (id)');
        $this->addSql('ALTER TABLE player_azul ADD CONSTRAINT FK_4FEE520F5614F281 FOREIGN KEY (game_azul_id) REFERENCES game_azul (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE personal_board_azul DROP FOREIGN KEY FK_77B2FCBFD3F165E7');
        $this->addSql('ALTER TABLE personal_board_azul DROP FOREIGN KEY FK_77B2FCBF99E6F5DF');
        $this->addSql('ALTER TABLE player_azul DROP FOREIGN KEY FK_4FEE520F5614F281');
        $this->addSql('DROP TABLE game_azul');
        $this->addSql('DROP TABLE personal_board_azul');
        $this->addSql('DROP TABLE player_azul');
    }
}
