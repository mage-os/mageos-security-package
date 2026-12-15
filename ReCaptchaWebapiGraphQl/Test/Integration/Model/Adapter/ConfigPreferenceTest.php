<?php
/**
 * Copyright 2026 Adobe
 * All Rights Reserved.
 */

declare(strict_types=1);

namespace Magento\ReCaptchaWebapiGraphQl\Test\Integration\Model\Adapter;

use Magento\ReCaptchaUi\Model\ReCaptchaConfigInterface as UiReCaptchaConfigInterface;
use Magento\ReCaptchaVersion2Checkbox\Model\Config as CheckboxConfig;
use Magento\ReCaptchaVersion2Invisible\Model\Config as InvisibleConfig;
use Magento\ReCaptchaVersion3Invisible\Model\Config as V3Config;
use Magento\ReCaptchaWebapiGraphQl\Model\Adapter\ReCaptchaConfigInterface;
use Magento\ReCaptchaWebapiGraphQl\Model\Adapter\Version2CheckboxConfig;
use Magento\ReCaptchaWebapiGraphQl\Model\Adapter\Version2InvisibleConfig;
use Magento\ReCaptchaWebapiGraphQl\Model\Adapter\Version3InvisibleConfig;
use Magento\ReCaptchaWebapiGraphQl\Model\Resolver\ReCaptchaFormConfig;
use Magento\ReCaptchaWebapiGraphQl\Model\Resolver\ReCaptchaV3;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

/**
 * @magentoAppArea graphql
 */
class ConfigPreferenceTest extends TestCase
{
    #[DataProvider('configClasses')]
    public function testCoreConfigResolvesToLegacyContract(string $configClass, string $adapterClass): void
    {
        $config = Bootstrap::getObjectManager()->create($configClass);

        self::assertInstanceOf($adapterClass, $config);
        self::assertInstanceOf(ReCaptchaConfigInterface::class, $config);
        self::assertInstanceOf(UiReCaptchaConfigInterface::class, $config);
    }

    public static function configClasses(): array
    {
        return [
            'v2 checkbox' => [CheckboxConfig::class, Version2CheckboxConfig::class],
            'v2 invisible' => [InvisibleConfig::class, Version2InvisibleConfig::class],
            'v3 invisible' => [V3Config::class, Version3InvisibleConfig::class],
        ];
    }

    public function testV3ConfigKeepsItsFormTypes(): void
    {
        self::assertNotEmpty(Bootstrap::getObjectManager()->create(V3Config::class)->getFormTypes());
    }

    public function testFormConfigProvidersSatisfyLegacyConsumer(): void
    {
        $providers = (new ReflectionProperty(ReCaptchaFormConfig::class, 'reCaptchaConfigProviders'))
            ->getValue(Bootstrap::getObjectManager()->create(ReCaptchaFormConfig::class));
        $legacyConsumer = static fn (ReCaptchaConfigInterface $config): string => $config::class;

        self::assertSame(['recaptcha', 'invisible', 'recaptcha_v3'], array_keys($providers));
        foreach ($providers as $provider) {
            self::assertIsString($legacyConsumer($provider));
        }
    }

    public function testV3ResolverReceivesLegacyContract(): void
    {
        $config = (new ReflectionProperty(ReCaptchaV3::class, 'reCaptchaV3Config'))
            ->getValue(Bootstrap::getObjectManager()->create(ReCaptchaV3::class));

        self::assertInstanceOf(ReCaptchaConfigInterface::class, $config);
    }
}
