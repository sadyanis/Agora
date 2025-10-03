<?php
namespace App\Entity\Game\Augustus;

use App\Entity\Game\DTO\Player;
use App\Repository\Game\Azul\PlayerAugRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity(repositoryClass: PlayerAugRepository::class)]
class PlayerAug extends Player
{
    #[ORM\ManyToOne(inversedBy: 'players')]

    private ?GameAug $gameAug = null;
    
    #[ORM\Column(type: 'integer')]
    private int $legions = 7;

    public function __construct()
    {
    }    /**
    * Get the value of turn
    * @return int
    */
   public function getlLgions(): int
   {
       return $this->legions;
   }


    public function setLegions(int $legionNumber): self
    {
        $this->legions = $legionNumber;
        return $this;
    }

    public function getGameAug(): ?GameAug
    {
        return $this->gameAug;
    }

    public function setGameAug(?GameAug $gameAug): static
    {
        $this->gameAug = $gameAug;

        return $this;
    }
}