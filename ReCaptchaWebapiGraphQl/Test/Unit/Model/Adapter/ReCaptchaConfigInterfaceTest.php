<?php
/**
 * Copyright 2026 Adobe
 * All Rights Reserved.
 */

declare(strict_types=1);

namespace Magento\ReCaptchaWebapiGraphQl\Test\Unit\Model\Adapter;

use Magento\ReCaptchaUi\Model\ReCaptchaConfigInterface as UiReCaptchaConfigInterface;
use Magento\ReCaptchaVersion2Checkbox\Model\Config as CheckboxConfig;
use Magento\ReCaptchaVersion2Invisible\Model\Config as InvisibleConfig;
use Magento\ReCaptchaVersion3Invisible\Model\Config as V3Config;
use Magento\ReCaptchaWebapiGraphQl\Model\Adapter\ReCaptchaConfigInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class ReCaptchaConfigInterfaceTest extends TestCase
{
    #[DataProvider('configClasses')]
    public function testCoreConfigImplementsUiContractWithGraphQlPresent(string $configClass): void
    {
        self::assertTrue(interface_exists(ReCaptchaConfigInterface::class));
        $config = (new ReflectionClass($configClass))->newInstanceWithoutConstructor();

        self::assertInstanceOf(UiReCaptchaConfigInterface::class, $config);
        self::assertNotInstanceOf(ReCaptchaConfigInterface::class, $config);
    }

    public static function configClasses(): array
    {
        return [
            'v2 checkbox' => [CheckboxConfig::class],
            'v2 invisible' => [InvisibleConfig::class],
            'v3 invisible' => [V3Config::class],
        ];
    }

    public function testCustomLegacyImplementationSatisfiesUiConsumer(): void
    {
        $config = $this->createStub(ReCaptchaConfigInterface::class);
        $config->method('getWebsiteKey')->willReturn('custom-site-key');
        $consumer = static fn (UiReCaptchaConfigInterface $adapter): string => $adapter->getWebsiteKey();

        self::assertSame('custom-site-key', $consumer($config));
    }
}
