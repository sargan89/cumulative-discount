<?php
namespace Prostor\CumDiscount\Logger;

use Monolog\Logger;
use Magento\Framework\Logger\Handler\Base as BaseHandler;

class Handler extends BaseHandler
{
    /**
     * Logging level
     * @var int
     */
    protected $loggerType = Logger::INFO;

    /**
     * File name
     * @var string
     */
    protected $fileName = '/var/log/prostor_cumdiscount.log';
}
