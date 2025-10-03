<?php

namespace App\Entity\Game\Augustus;

use Doctrine\ORM\Mapping as ORM;
use App\Entity\Game\DTO\Component;
use Doctrine\ORM\Mapping\MappedSuperclass;

#[MappedSuperclass]
class CardAug extends Component
{
    #[ORM\Column(type: 'string')]
    private string $name;

    #[ORM\Column(type: 'integer')]
    private ?int $value;

    #[ORM\Column(type: 'json')]
    private array $legionType = [];



    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getValue(): int
    {
        return $this->value;
    }

    public function setValue(int $value): self
    {
        $this->value = $value;
        return $this;
    }

    public function getLegionType(): array
    {
        return $this->legionType;
    }

    public function setLegionType(array $legionType): self
    {
        $this->legionType = $legionType;
        return $this;
    }

    public function getAbilityId(): int
    {
        return $this->abilityId;
    }

    public function setAbilityId(int $abilityId): self
    {
        $this->abilityId = $abilityId;
        return $this;
    }
}