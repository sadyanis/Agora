<?php

namespace App\Entity\Game\Azul;

use App\Entity\Game\DTO\Game;
use App\Repository\Game\Azul\GameAzulRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;

#[ORM\Entity(repositoryClass: GameAzulRepository::class)]
class GameAzul extends Game
{
    #[ORM\OneToMany(mappedBy: 'gameAzul', targetEntity: PlayerAzul::class)]
    private Collection $players;

    #[ORM\Column(type: 'json')]
    private array $bag = [];

    #[ORM\Column(type: 'json')]
    private array $center = [];

    #[ORM\Column(type: 'json')]
    private array $box = [];

    #[ORM\Column(type: 'json')]
    private array $tileLayings = [];
    #[ORM\Column(type: 'boolean')]
    private bool $decoration_phase = false;

    #[ORM\Column(type: 'integer')]
    private int $winner = 0;

    public function __construct()
    {
        $this->players = new ArrayCollection();
    }

    public function getWinner(): int
    {
        return $this->winner;
    }

    public function setWinner(int $winner): self
    {
        $this->winner = $winner;
        return $this;
    }
    public function setId (?int $id): void
    {
        $this->id = $id;
    }
    /**
    * @return Collection<int, PlayerAzul>
    */
    public function getPlayers(): Collection
    {
        return $this->players;
    }

    public function addPlayer(PlayerAzul $player): static
    {
        if (!$this->players->contains($player)) {
            $this->players[] = $player;
            $player->setGameAzul($this);
        }
        return $this;
    }

    public function removePlayer(PlayerAzul $player): static
    {
        if ($this->players->removeElement($player)) {
            if ($player->getGameAzul() === $this) {
                $player->setGameAzul(null);
            }
        }
        return $this;
    }

    public function getBag(): array
    {
        return $this->bag;
    }

    public function setBag(array $bag): self
    {
        $this->bag = $bag;
        return $this;
    }

    public function getCenter(): array
    {
        return $this->center;
    }

    public function setCenter(array $center): self
    {
        $this->center = $center;
        return $this;
    }

    public function getBox(): array
    {
        return $this->box;
    }

    public function setBox(array $box): self
    {
        $this->box = $box;
        return $this;
    }

    public function getTileLayings(): array
    {
        return $this->tileLayings;
    }

    public function setTileLayings(array $tileLayings): self
    {
        $this->tileLayings = $tileLayings;
        return $this;
    }
    public function isDecorationPhase(): bool
    {
        return $this->decoration_phase;
    }
    public function setDecorationPhase(bool $decoration_phase): self
    {
        $this->decoration_phase = $decoration_phase;
        return $this;
    }
}