<?php

namespace App\Entity\Game\Augustus;

use Doctrine\ORM\Mapping as ORM;
use App\Entity\Game\DTO\Component;


class CenterAug extends Component
{

    #[ORM\Column(type: 'json')]
    private array $missions = [];

    #[ORM\OneToOne(targetEntity: GameAug::class, inversedBy: 'centerAug')]
    #[ORM\JoinColumn(nullable: false)]
    private GameAug $gameAug;

    public function getGameAug(): GameAug
    {
        return $this->gameAug;
    }

    public function setGameAug(GameAug $gameAug): self
    {
        $this->gameAug = $gameAug;
        return $this;
    }

    public function getMissions(): array
    {
        return $this->missions;
    }

    public function setMissions(array $missions): self
    {
        $this->missions = $missions;
        return $this;
    }

}