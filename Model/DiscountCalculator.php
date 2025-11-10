<?php
namespace Prostor\CumDiscount\Model;

class DiscountCalculator
{
    private array $thresholds;

    /**
     * @param array $thresholds
     */
    public function __construct(array $thresholds = [])
    {
        $this->thresholds = $thresholds ?: [
            0 => 0,
            1000 => 3,
            5000 => 5,
            10000 => 10,
            20000 => 15
        ];
    }

    /**
     * Get discount percent by purchase amount
     *
     * @param float $spent
     * @return float
     */
    public function getDiscountPercent(float $spent): float
    {
        $applicable = 0;
        foreach ($this->thresholds as $limit => $percent) {
            if ($spent >= $limit) {
                $applicable = $percent;
            }
        }
        return $applicable;
    }

    /**
     * Calculate the discount amount
     *
     * @param float $subtotal
     * @param float $spent
     * @return float
     */
    public function calculateDiscount(float $subtotal, float $spent): float
    {
        $percent = $this->getDiscountPercent($spent);
        return round(($subtotal * $percent) / 100, 2);
    }
}
