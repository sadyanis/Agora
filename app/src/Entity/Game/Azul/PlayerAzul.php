<?php

namespace App\Entity\Game\Azul;

use App\Entity\Game\DTO\Player;
use App\Repository\Game\Azul\PlayerAzulRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PlayerAzulRepository::class)]
class PlayerAzul extends Player
{
   
    #[ORM\ManyToOne(inversedBy: 'players')]
    private ?GameAzul $gameAzul = null;
    
    #[ORM\OneToOne(mappedBy: 'player', targetEntity: PersonalBoardAzul::class, cascade: ['persist', 'remove'])]
    private ?PersonalBoardAzul $personalBoard = null;

    public function __construct(string $playerName)
    {
        $this->setUsername($playerName);

    }


    public function getGameAzul(): ?GameAzul
    {
        return $this->gameAzul;
    }

    public function setGameAzul(?GameAzul $gameAzul): static
    {
        $this->gameAzul = $gameAzul;

        return $this;
    }
    
    public function getPersonalBoard(): ?PersonalBoardAzul
    {
        return $this->personalBoard;
    }

    public function setPersonalBoard(?PersonalBoardAzul $personalBoard): static
    {
        $this->personalBoard = $personalBoard;
        return $this;
    }
}