<?php
namespace Prostor\CumDiscount\Test\Unit\Model;

use PHPUnit\Framework\TestCase;
use Prostor\CumDiscount\Model\DiscountCalculator;

/**
 * Unit tests for DiscountCalculator.
 *
 * These tests verify the correct calculation of discount percentages
 * based on the thresholds defined in the constructor.
 */
class DiscountCalculatorTest extends TestCase
{
    private DiscountCalculator $calculator;

    /**
     * Set up the calculator with predefined thresholds.
     * Thresholds map: amount spent => discount percent.
     */
    protected function setUp(): void
    {
        $this->calculator = new DiscountCalculator([
            0 => 0,
            1000 => 3,
            5000 => 5,
            10000 => 10,
            20000 => 15
        ]);
    }

    /**
     * Test that no discount is applied if spent amount is below the threshold.
     */
    public function testNoDiscountBelowThreshold(): void
    {
        $discount = $this->calculator->calculateDiscount(1000, 500);
        $this->assertEquals(0, $discount);
    }

    /**
     * Test correct mapping of spent amount to discount percent.
     * Ensures getDiscountPercent returns expected values.
     */
    public function testCorrectDiscountPercentMapping(): void
    {
        $this->assertEquals(0, $this->calculator->getDiscountPercent(0));
        $this->assertEquals(3, $this->calculator->getDiscountPercent(1000));
        $this->assertEquals(5, $this->calculator->getDiscountPercent(7000));
        $this->assertEquals(10, $this->calculator->getDiscountPercent(15000));
        $this->assertEquals(15, $this->calculator->getDiscountPercent(30000));
    }

    /**
     * Test actual discount calculation based on subtotal and percent.
     * Verifies that calculateDiscount returns correct numeric discount.
     */
    public function testDiscountCalculation(): void
    {
        $discount = $this->calculator->calculateDiscount(1000, 6000);
        $this->assertEquals(50.0, $discount); // 5% of 1000
    }
}
