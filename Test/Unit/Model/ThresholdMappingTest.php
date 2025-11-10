<?php
namespace Prostor\CumDiscount\Test\Unit\Model;

use PHPUnit\Framework\TestCase;
use Prostor\CumDiscount\Model\DiscountCalculator;

/**
 * Unit tests for threshold to discount percent mapping.
 *
 * These tests verify that the DiscountCalculator correctly determines
 * the discount percent based on the amount spent and defined thresholds.
 */
class ThresholdMappingTest extends TestCase
{
    private DiscountCalculator $calculator;

    /**
     * Set up the calculator with updated thresholds for testing.
     */
    protected function setUp(): void
    {
        $this->calculator = new DiscountCalculator([
            0 => 0,
            4000 => 3,
            8000 => 5,
            15000 => 10,
        ]);
    }

    /**
     * Test that given spent amounts are mapped to the correct discount percent.
     *
     * @dataProvider thresholdsProvider
     */
    public function testThresholdToPercentMapping(float $spent, float $expectedPercent): void
    {
        $this->assertEquals(
            $expectedPercent,
            $this->calculator->getDiscountPercent($spent)
        );
    }

    /**
     * Data provider for testThresholdToPercentMapping.
     * Returns pairs of [spentAmount, expectedDiscountPercent].
     */
    public function thresholdsProvider(): array
    {
        return [
            [0, 0],        // Below first threshold → 0%
            [3999, 0],     // Just below 4000 → 0%
            [4000, 3],     // Exactly first threshold → 3%
            [5000, 3],     // Between 4000 and 8000 → 3%
            [8000, 5],     // Exactly second threshold → 5%
            [12000, 5],    // Between 8000 and 15000 → 5%
            [16000, 10],   // Above highest threshold → 10%
        ];
    }
}
