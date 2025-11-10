<?php
namespace Prostor\CumDiscount\Model\Service;

use Magento\Framework\HTTP\Client\Curl;
use Magento\Framework\App\CacheInterface;
use Prostor\CumDiscount\Model\Config;
use Prostor\CumDiscount\Logger\Logger;

class LoyaltyClient
{
    /**
     * @var Config
     */
    protected Config $config;

    /**
     * @var Curl
     */
    protected Curl $curl;

    /**
     * @var Logger
     */
    protected Logger $logger;

    /**
     * @var CacheInterface
     */
    protected CacheInterface $cache;

    /**
     * @param Config $config
     * @param Curl $curl
     * @param Logger $logger
     * @param CacheInterface $cache
     */
    public function __construct(
        Config $config,
        Curl $curl,
        Logger $logger,
        CacheInterface $cache
    ) {
        $this->config = $config;
        $this->curl = $curl;
        $this->logger = $logger;
        $this->cache = $cache;
    }

    /**
     * Get total spent amount for customer over 90 days (cached in Redis for 5 minutes)
     *
     * @param int $customerId
     * @return float|null
     */
    public function getCustomerSpentAmount(int $customerId): ?float
    {
        $settings = $this->config->getSettings();

        // Check if module enabled
        if (empty($settings['enabled'])) {
            $this->logger->warning('Cumulative discount is disabled.');
            return null;
        }

        // Check API URL and token
        if (empty($settings['api_url']) || empty($settings['token'])) {
            $this->logger->error('API URL or TOKEN not configured', [
                'api_url' => $settings['api_url'] ?? null,
                'token' => $settings['token'] ?? null
            ]);
            return null;
        }

        $cacheKey = 'prostor_cumdiscount_spent_' . $customerId;
        $cached = $this->cache->load($cacheKey);

        if ($cached !== false) {
            return (float)$cached;
        }

        // Cache MISS → call API
        $url = rtrim($settings['api_url'], '/') . '?customer_id=' . $customerId . '&window_days=90';
        $spentAmount = null;

        try {
            $this->curl->setHeaders([
                'Authorization' => 'Bearer ' . $settings['token'],
                'Content-Type' => 'application/json'
            ]);

            $this->curl->setTimeout((int)($settings['timeout'] ?? 5));
            $this->curl->get($url);

            $status = $this->curl->getStatus();
            $body = $this->curl->getBody();

            if ($status === 200) {
                $data = json_decode($body, true);
                if (isset($data['spent_amount'])) {
                    $spentAmount = (float)$data['spent_amount'];

                    // Cache for 5 minutes (300 sec) or custom TTL
                    $ttl = !empty($settings['ttl']) ? (int)$settings['ttl'] : 300;
                    $this->cache->save($spentAmount, $cacheKey, [], $ttl);
                } else {
                    $this->logger->warning('Loyalty API missing spent_amount', ['data' => $data]);
                }
            } else {
                $this->logger->warning('Loyalty API returned non-200 status', ['status' => $status]);
            }

        } catch (\Exception $e) {
            $this->logger->warning('Loyalty API unavailable, skipping discount.', [
                'customer_id' => $customerId,
                'exception' => $e->getMessage()
            ]);
            return null;
        }

        return $spentAmount;
    }
}
