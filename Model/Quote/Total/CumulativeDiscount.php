<?php
declare(strict_types=1);

namespace Prostor\CumDiscount\Model\Quote\Total;

use Magento\Quote\Api\Data\ShippingAssignmentInterface;
use Magento\Quote\Model\Quote\Address\Total;
use Magento\Quote\Model\Quote\Address\Total\AbstractTotal;
use Magento\Quote\Model\Quote;
use Prostor\CumDiscount\Model\Config;
use Prostor\CumDiscount\Model\Service\LoyaltyClient;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;

class CumulativeDiscount extends AbstractTotal
{
    /**
     * @var Config
     */
    protected Config $config;

    /**
     * @var LoyaltyClient
     */
    protected LoyaltyClient $loyaltyClient;

    /**
     * @var ProductCollectionFactory
     */
    protected ProductCollectionFactory $productCollectionFactory;

    /**
     * @param Config $config
     * @param LoyaltyClient $loyaltyClient
     * @param ProductCollectionFactory $productCollectionFactory
     */
    public function __construct(
        Config $config,
        LoyaltyClient $loyaltyClient,
        ProductCollectionFactory $productCollectionFactory
    ) {
        $this->config = $config;
        $this->loyaltyClient = $loyaltyClient;
        $this->productCollectionFactory = $productCollectionFactory;
        $this->setCode('prostor_cumulative_discount');
    }

    /**
     * Collect discount
     *
     * @param Quote $quote
     * @param ShippingAssignmentInterface $shippingAssignment
     * @param Total $total
     * @return $this|CumulativeDiscount
     */
    public function collect(
        Quote $quote,
        ShippingAssignmentInterface $shippingAssignment,
        Total $total
    ) {
        parent::collect($quote, $shippingAssignment, $total);

        // Skip guests
        if (!$quote->getCustomerId() || !$this->config->isEnabled()) {
            return $this;
        }

        // Eligible items amount (promo_excluded = 0)
        $eligibleAmount = $this->getEligibleItems($quote);

        if ($eligibleAmount == 0) {
            return $this;
        }

        // Get spent amount from loyalty API
        $customerId = (int)$quote->getCustomerId();
        $spentAmount = $this->loyaltyClient->getCustomerSpentAmount($customerId);

        // Get discount thresholds
        $thresholds = $this->config->getDiscountThresholds();
        $discountPercent = 0;
        foreach ($thresholds as $threshold => $percent) {
            if ($spentAmount >= $threshold) {
                $discountPercent = $percent;
            }
        }

        if ($discountPercent == 0) {
            return $this;
        }

        $discountAmount = $eligibleAmount * ($discountPercent / 100);

        //Apply cumulative discount
        if ($discountAmount > 0) {
            $label = 'Prostor Cumulative';
            $total->setDiscountDescription($label);
            $total->setDiscountAmount($discountAmount);
            $total->setBaseDiscountAmount($discountAmount);
            $total->setSubtotalWithDiscount($total->getSubtotal() + $discountAmount);
            $total->setBaseSubtotalWithDiscount($total->getBaseSubtotal() + $discountAmount);

            $quote->setData('prostor_cumulative_discount', -$discountAmount);
            $total->addTotalAmount($this->getCode(), -$discountAmount);
            $total->addBaseTotalAmount($this->getCode(), -$discountAmount);
        }

        return $this;
    }

    /**
     * Get eligible product items amount
     *
     * @param $quote
     * @return float
     */
    protected function getEligibleItems($quote):float
    {
        $productIds = [];
        foreach ($quote->getAllItems() as $item) {
            $productIds[] = $item->getProductId();
        }

        $productCollection = $this->productCollectionFactory->create()
            ->addAttributeToSelect(['promo_excluded'])
            ->addFieldToFilter('entity_id', ['in' => $productIds])
            ->load();

        $productsById = [];
        foreach ($productCollection as $product) {
            $productsById[$product->getId()] = $product;
        }

        $eligibleAmount = 0;
        foreach ($quote->getAllItems() as $item) {
            $product = $productsById[$item->getProductId()] ?? null;
            if ($product && !$product->getData('promo_excluded')) {
                $eligibleAmount += (float)$item->getRowTotal();
            }
        }
        return $eligibleAmount;
    }
}
