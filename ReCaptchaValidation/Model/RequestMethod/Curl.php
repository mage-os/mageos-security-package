<?php
/**
 * Copyright 2026 Mage-OS
 * All Rights Reserved.
 */

declare(strict_types=1);

namespace Magento\ReCaptchaValidation\Model\RequestMethod;

use ReCaptcha\RequestMethod\Curl as GoogleCurl;

/**
 * Bounds the siteverify request in time and treats HTTP error statuses as connection failures
 */
class Curl extends GoogleCurl
{
    /**
     * @param int $connectTimeout Seconds allowed for connecting, including the TLS handshake
     * @param int $timeout Seconds allowed for the whole request
     */
    public function __construct(
        private readonly int $connectTimeout = 5,
        private readonly int $timeout = 10
    ) {
    }

    /**
     * @inheritdoc
     */
    public function setoptArray($ch, array $options): bool
    {
        return parent::setoptArray($ch, $options + [
            CURLOPT_CONNECTTIMEOUT => $this->connectTimeout,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_FAILONERROR => true,
        ]);
    }
}
