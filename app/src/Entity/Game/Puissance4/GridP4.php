<?php

namespace App\Entity\Game\Puissance4;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GridP4Repository::class)]
class GridP4
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: "CUSTOM")]
    #[ORM\CustomIdGenerator(class: "App\Generator\Game\GridIdGenerator")]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\ManyToOne(targetEntity: GameP4::class, inversedBy: 'gridStatuses')]
    #[ORM\JoinColumn(nullable: false)]
    private ?GameP4 $game;

    #[ORM\Column(type: 'json')]
    private array $data = [
        [0,0,0,0,0,0,0],
        [0,0,0,0,0,0,0],
        [0,0,0,0,0,0,0],
        [0,0,0,0,0,0,0],
        [0,0,0,0,0,0,0],
        [0,0,0,0,0,0,0]
    ]; // Représentation du plateau sous forme de matrice

    #[ORM\Column(type: 'datetime')]
    private \DateTime $createdAt;

    public function __construct(GameP4 $game)
    {
        $this->game = $game;
        $this->createdAt = new \DateTime();
    }
    public function getId(): ?int
    {
        return $this->id;
    }

    public function addToken(int $column, int $playerId): bool
    {
        // Vérifier si la colonne est valide
        if ($column < 0 || $column >= 7) {
            return false;
        }

        // Trouver la première ligne vide dans la colonne
        for ($row = 5; $row >= 0; $row--) {
            if ($this->data[$row][$column] === 0) { // La case est vide (0)
                $this->data[$row][$column] = $playerId; // Placer le jeton avec l'ID du joueur
                return true;
            }
        }

        return false; // La colonne est pleine
    }

    public function getData(): array
    {
        return $this->data;
    }

    public function setData(array $data): self
    {
        $this->data = $data;
        return $this;
    }

    public function getCreatedAt(): \DateTime
    {
        return $this->createdAt;
    }

    public function addMove(int $column, int $player): bool
    {
        for ($row = 5; $row >= 0; $row--) {
            if ($this->data[$row][$column] === 0) {
                $this->data[$row][$column] = $player;
                return true; // Move successful
            }
        }
        return false; // Column is full
    }
}
