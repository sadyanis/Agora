<?php

namespace App\Entity\Game\Augustus;

use App\Entity\Game\DTO\Game;
use App\Repository\Game\Azul\GameAugRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;

#[ORM\Entity(repositoryClass: GameAugRepository::class)]
class GameAug extends Game
{
    #[ORM\OneToMany(mappedBy: 'gameAug', targetEntity: PlayerAug::class)]
    private Collection $players;

    #[ORM\Column(type: 'json')]
    private array $bag = [];

    #[ORM\OneToOne(targetEntity: CenterAug::class, mappedBy: 'gameAug', cascade: ['persist', 'remove'])]
    private ?CenterAug $centerAug = null;

    public function getCenterAug(): ?CenterAug
    {
        return $this->centerAug;
    }

    public function setCenterAug(?CenterAug $centerAug): self
    {
        // unset the owning side of the relation if necessary
        if ($centerAug === null && $this->centerAug !== null) {
            $this->centerAug->setGameAug(null);
        }

        // set the owning side of the relation if necessary
        if ($centerAug !== null && $centerAug->getGameAug() !== $this) {
            $centerAug->setGameAug($this);
        }

        $this->centerAug = $centerAug;

        return $this;
    }

    public function __construct()
    {
        $this->players = new ArrayCollection();
    }

    /**
     * @return Collection<int, PlayerAug>
     */
    public function getPlayers(): Collection
    {
        return $this->players;
    }

    public function addPlayer(PlayerAug $player): static
    {
        if (!$this->players->contains($player)) {
            $this->players[] = $player;
            $player->setGameAug($this);
        }
        return $this;
    }

    public function removePlayer(PlayerAug $player): static
    {
        if ($this->players->removeElement($player)) {
            if ($player->getGameAug() === $this) {
                $player->setGameAug(null);
            }
        }
        return $this;
    }

    public function getBag(): array
    {
        return $this->bag;
    }

    public function setBag(array $bag): static
    {
        $this->bag = $bag;
        return $this;
    }

}