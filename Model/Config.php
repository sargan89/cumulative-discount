<?php
declare(strict_types=1);

namespace Prostor\CumDiscount\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Config
{
    /**
     * @var ScopeConfigInterface
     */
    private $scopeConfig;

    private const XML_PATH_ENABLED     = 'prostor_cumdiscount/general/enabled';
    private const XML_PATH_API_URL     = 'prostor_cumdiscount/general/api_url';
    private const XML_PATH_API_TOKEN   = 'prostor_cumdiscount/general/token';
    private const XML_PATH_API_TIMEOUT = 'prostor_cumdiscount/general/timeout';
    private const XML_PATH_CACHE_TTL   = 'prostor_cumdiscount/general/ttl';
    private const XML_PATH_THRESHOLDS  = 'prostor_cumdiscount/discount/thresholds';

    /**
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(ScopeConfigInterface $scopeConfig)
    {
        $this->scopeConfig = $scopeConfig;
    }

    /**
     * Check if module is enabled
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_ENABLED, ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * Get API base URL
     *
     * @param int|null $storeId
     * @return string
     */
    public function getApiUrl(?int $storeId = null): string
    {
        return (string)$this->scopeConfig->getValue(self::XML_PATH_API_URL, ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * Get API token
     *
     * @param int|null $storeId
     * @return string
     */
    public function getApiToken(?int $storeId = null): string
    {
        return (string)$this->scopeConfig->getValue(self::XML_PATH_API_TOKEN, ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * Get API timeout (seconds)
     *
     * @param int|null $storeId
     * @return int
     */
    public function getApiTimeout(?int $storeId = null): int
    {
        return (int)$this->scopeConfig->getValue(self::XML_PATH_API_TIMEOUT, ScopeInterface::SCOPE_STORE, $storeId) ?: 5;
    }

    /**
     * Get cache TTL (seconds)
     *
     * @param int|null $storeId
     * @return int
     */
    public function getCacheTtl(?int $storeId = null): int
    {
        return (int)$this->scopeConfig->getValue(self::XML_PATH_CACHE_TTL, ScopeInterface::SCOPE_STORE, $storeId) ?: 300;
    }

    /**
     * Get threshold mapping as array, e.g. [4000 => 3, 8000 => 5]
     *
     * @param int|null $storeId
     * @return array
     */
    public function getDiscountThresholds(?int $storeId = null): array
    {
        $raw = (string)$this->scopeConfig->getValue(self::XML_PATH_THRESHOLDS, ScopeInterface::SCOPE_STORE, $storeId);

        if (empty($raw)) {
            return [];
        }

        // 2 options: "4000=3,8000=5" or "4000:3,8000:5"
        $thresholds = [];
        foreach (explode(',', $raw) as $pair) {
            $pair = trim($pair);
            if ($pair === '') continue;

            // Split by "=" or ":" — 2 variants possible
            $parts = preg_split('/[:=]/', $pair);
            if (count($parts) === 2) {
                [$amount, $discount] = array_map('trim', $parts);
                if (is_numeric($amount) && is_numeric($discount)) {
                    $thresholds[(float)$amount] = (float)$discount;
                }
            }
        }

        ksort($thresholds);
        return $thresholds;
    }

    /**
     * Helper: return all settings as array
     *
     * @param int|null $storeId
     * @return array
     */
    public function getSettings(?int $storeId = null): array
    {
        return [
            'enabled' => $this->isEnabled($storeId),
            'api_url' => $this->getApiUrl($storeId),
            'token'   => $this->getApiToken($storeId),
            'timeout' => $this->getApiTimeout($storeId),
            'ttl'     => $this->getCacheTtl($storeId),
        ];
    }
}
