<?php

namespace App\Entity\Game\Azul;

use App\Entity\Game\DTO\Component;
use App\Repository\Game\Azul\PersonalBoardAzulRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PersonalBoardAzulRepository::class)]
class PersonalBoardAzul extends Component
{
    #[ORM\OneToOne(inversedBy: 'personalBoard', targetEntity: PlayerAzul::class)]
    private ?PlayerAzul $player = null;

    #[ORM\Column(type: 'json')]
    private array $wall = [];

    #[ORM\Column(type: 'json')]
    private array $patternLine = [];

    #[ORM\Column(type: 'json')]
    private array $floorLine = [];

    public function getPlayer(): ?PlayerAzul
    {
        return $this->player;
    }

    public function setPlayer(?PlayerAzul $player): self
    {
        $this->player = $player;
        return $this;
    }

    public function getWall(): array
    {
        return $this->wall;
    }

    public function setWall(array $wall): self
    {
        $this->wall = $wall;
        return $this;
    }

    public function getPatternLine(): array
    {
        return $this->patternLine;
    }

    public function setPatternLine(array $patternLine): self
    {
        $this->patternLine = $patternLine;
        return $this;
    }

    public function getFloorLine(): array
    {
        return $this->floorLine;
    }

    public function setFloorLine(array $floorLine): self
    {
        $this->floorLine = $floorLine;
        return $this;
    }
}
