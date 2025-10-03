<?php

namespace App\Entity\Game\Puissance4;

use App\Entity\Game\DTO\Player;
use App\Repository\Game\Puissance4\PlayerP4Repository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PlayerP4Repository::class)]
class PlayerP4
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: "CUSTOM")]
    #[ORM\CustomIdGenerator(class: "App\Generator\Game\PlayerIdGenerator")]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    protected ?string $username = null;


    #[ORM\Column(nullable: false)]
    protected bool $excluded = false;


        public function __construct(string $username)
    {
        $this->username = $username;
    }
    

    
    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }
    
    public function getUsername(): ?string
    {
        return $this->username;
    }
    
    public function setUsername(?string $username): static
    {
        $this->username = $username;
        
        return $this;
    }
    public function isExcluded(): bool
    {
        return $this->excluded;
    }

    public function setExcluded(bool $excluded): void
    {
        $this->excluded = $excluded;
    }

}
