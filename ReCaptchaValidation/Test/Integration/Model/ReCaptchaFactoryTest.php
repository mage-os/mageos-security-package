<?php
/**
 * Copyright 2026 Mage-OS
 * All Rights Reserved.
 */

declare(strict_types=1);

namespace Magento\ReCaptchaValidation\Test\Integration\Model;

use Magento\ReCaptchaValidation\Model\ReCaptchaFactory;
use Magento\ReCaptchaValidation\Model\RequestMethod\Curl;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;
use ReCaptcha\ReCaptcha;
use ReCaptcha\RequestMethod\CurlPost;
use ReflectionProperty;

class ReCaptchaFactoryTest extends TestCase
{
    public function testCreatedReCaptchaVerifiesOverCurl(): void
    {
        $reCaptcha = Bootstrap::getObjectManager()->get(ReCaptchaFactory::class)
            ->create(['secret' => 'test-secret']);

        $requestMethod = (new ReflectionProperty(ReCaptcha::class, 'requestMethod'))->getValue($reCaptcha);

        self::assertInstanceOf(CurlPost::class, $requestMethod);
        self::assertInstanceOf(
            Curl::class,
            (new ReflectionProperty(CurlPost::class, 'curl'))->getValue($requestMethod)
        );
    }
}
