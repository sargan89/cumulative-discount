<?php
namespace Prostor\CumDiscount\Controller\Loyalty;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\Result\JsonFactory;

class Cumulative extends Action
{
    /** @var JsonFactory */
    private JsonFactory $resultJsonFactory;

    /**
     * @param Context $context
     * @param JsonFactory $resultJsonFactory
     */
    public function __construct(
        Context $context,
        JsonFactory $resultJsonFactory
    ) {
        parent::__construct($context);
        $this->resultJsonFactory = $resultJsonFactory;
    }

    /**
     * Emulated loyalty API response
     * Example: /prostor_cumdiscount/loyalty/cumulative?customer_id=1&window_days=90
     */
    public function execute()
    {
        $result = $this->resultJsonFactory->create();

        $customerId = (int)($this->getRequest()->getParam('customer_id') ?? 0);
        $windowDays = (int)($this->getRequest()->getParam('window_days') ?? 90);

        // Predefined spent amounts for testing
        $spendMap = [
            1 => 8123.50,
            2 => 3500.00,
            3 => 12000.00
        ];

        // If customer not found, return 404
        if (!$customerId || !isset($spendMap[$customerId])) {
            return $result->setHttpResponseCode(404)
                ->setData(['error' => 'Customer not found']);
        }

        // Build response data
        $response = [
            'customer_id' => $customerId,
            'window_days' => $windowDays,
            'spent_amount' => $spendMap[$customerId],
            'currency' => 'UAH',
            'as_of' => gmdate('Y-m-d\TH:i:s\Z'),
        ];

        return $result->setData($response);
    }
}
