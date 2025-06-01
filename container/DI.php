<?php
declare(strict_types=1);

namespace app\container;

use app\services\Logger;
use Psr\Log\LoggerInterface;

class DI
{
    /**
     * @return void
     */
    public static function init(): void
    {
        \Yii::$container->set(LoggerInterface::class, Logger::class);
    }
}