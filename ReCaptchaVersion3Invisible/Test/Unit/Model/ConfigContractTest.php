<?php
/**
 * Copyright 2026 Adobe
 * All Rights Reserved.
 */

declare(strict_types=1);

namespace Magento\ReCaptchaVersion3Invisible\Test\Unit\Model;

use LogicException;
use Magento\ReCaptchaUi\Model\ReCaptchaConfigInterface;
use Magento\ReCaptchaVersion3Invisible\Model\Config;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
class ConfigContractTest extends TestCase
{
    public function testConfigLoadsWithoutGraphQl(): void
    {
        self::assertFalse(class_exists(Config::class, false));
        $forbidGraphQl = static function (string $class): void {
            if (str_starts_with($class, 'Magento\\ReCaptchaWebapiGraphQl\\')) {
                throw new LogicException('GraphQL autoloading is forbidden: ' . $class);
            }
        };
        spl_autoload_register($forbidGraphQl, true, true);

        try {
            self::assertTrue(class_exists(Config::class));
            self::assertTrue(is_subclass_of(Config::class, ReCaptchaConfigInterface::class));
        } finally {
            spl_autoload_unregister($forbidGraphQl);
        }
    }
}
