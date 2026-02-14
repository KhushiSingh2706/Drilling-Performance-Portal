<?php

namespace App\Entity;

use App\Repository\BlockMetaDetailRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=BlockMetaDetailRepository::class)
 */
class BlockMetaDetail
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $block;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $coalField;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $state;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $district1;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $district2;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $area;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $typeOfBlock;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $executedThrough;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $agency;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $fundType;

    /**
     * @ORM\Column(type="float")
     */
    private $envisagedMeterage;

    /**
     * @ORM\Column(type="float")
     */
    private $drilledUptoMarch2024;

    /**
     * @ORM\Column(type="float")
     */
    private $proposedDrillingFY2024;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBlock(): ?string
    {
        return $this->block;
    }

    public function setBlock(string $block): self
    {
        $this->block = $block;

        return $this;
    }

    public function getCoalField(): ?string
    {
        return $this->coalField;
    }

    public function setCoalField(string $coalField): self
    {
        $this->coalField = $coalField;

        return $this;
    }

    public function getState(): ?string
    {
        return $this->state;
    }

    public function setState(string $state): self
    {
        $this->state = $state;

        return $this;
    }

    public function getDistrict1(): ?string
    {
        return $this->district1;
    }

    public function setDistrict1(string $district1): self
    {
        $this->district1 = $district1;

        return $this;
    }

    public function getDistrict2(): ?string
    {
        return $this->district2;
    }

    public function setDistrict2(string $district2): self
    {
        $this->district2 = $district2;

        return $this;
    }

    public function getArea(): ?string
    {
        return $this->area;
    }

    public function setArea(string $area): self
    {
        $this->area = $area;

        return $this;
    }

    public function getTypeOfBlock(): ?string
    {
        return $this->typeOfBlock;
    }

    public function setTypeOfBlock(string $typeOfBlock): self
    {
        $this->typeOfBlock = $typeOfBlock;

        return $this;
    }

    public function getExecutedThrough(): ?string
    {
        return $this->executedThrough;
    }

    public function setExecutedThrough(string $executedThrough): self
    {
        $this->executedThrough = $executedThrough;

        return $this;
    }

    public function getAgency(): ?string
    {
        return $this->agency;
    }

    public function setAgency(string $agency): self
    {
        $this->agency = $agency;

        return $this;
    }

    public function getFundType(): ?string
    {
        return $this->fundType;
    }

    public function setFundType(string $fundType): self
    {
        $this->fundType = $fundType;

        return $this;
    }

    public function getEnvisagedMeterage(): ?float
    {
        return $this->envisagedMeterage;
    }

    public function setEnvisagedMeterage(float $envisagedMeterage): self
    {
        $this->envisagedMeterage = $envisagedMeterage;

        return $this;
    }

    public function getDrilledUptoMarch2024(): ?float
    {
        return $this->drilledUptoMarch2024;
    }

    public function setDrilledUptoMarch2024(float $drilledUptoMarch2024): self
    {
        $this->drilledUptoMarch2024 = $drilledUptoMarch2024;

        return $this;
    }

    public function getProposedDrillingFY2024(): ?float
    {
        return $this->proposedDrillingFY2024;
    }

    public function setProposedDrillingFY2024(float $proposedDrillingFY2024): self
    {
        $this->proposedDrillingFY2024 = $proposedDrillingFY2024;

        return $this;
    }
}
