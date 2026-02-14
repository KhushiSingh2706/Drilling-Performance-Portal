<?php

namespace App\Entity;

use App\Repository\BlockDetailRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=BlockDetailRepository::class)
 */
class BlockDetail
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
     * @ORM\Column(type="date")
     */
    private $date;

    /**
     * @ORM\Column(type="float")
     */
    private $achievementOnDate;

    /**
     * @ORM\Column(type="float")
     */
    private $cumulativeAchievementOfMonth;

    /**
     * @ORM\Column(type="float")
     */
    private $achievementInFY;

    /**
     * @ORM\Column(type="float")
     */
    private $cumulativeAchievementSinceCommencement;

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

    public function getDate(): ?\DateTimeInterface
    {
        return $this->date;
    }

    public function setDate(\DateTimeInterface $date): self
    {
        $this->date = $date;

        return $this;
    }

    public function getAchievementOnDate(): ?float
    {
        return $this->achievementOnDate;
    }

    public function setAchievementOnDate(float $achievementOnDate): self
    {
        $this->achievementOnDate = $achievementOnDate;

        return $this;
    }

    public function getCumulativeAchievementOfMonth(): ?float
    {
        return $this->cumulativeAchievementOfMonth;
    }

    public function setCumulativeAchievementOfMonth(float $cumulativeAchievementOfMonth): self
    {
        $this->cumulativeAchievementOfMonth = $cumulativeAchievementOfMonth;

        return $this;
    }

    public function getAchievementInFY(): ?float
    {
        return $this->achievementInFY;
    }

    public function setAchievementInFY(float $achievementInFY): self
    {
        $this->achievementInFY = $achievementInFY;

        return $this;
    }

    public function getCumulativeAchievementSinceCommencement(): ?float
    {
        return $this->cumulativeAchievementSinceCommencement;
    }

    public function setCumulativeAchievementSinceCommencement(float $cumulativeAchievementSinceCommencement): self
    {
        $this->cumulativeAchievementSinceCommencement = $cumulativeAchievementSinceCommencement;

        return $this;
    }
}
