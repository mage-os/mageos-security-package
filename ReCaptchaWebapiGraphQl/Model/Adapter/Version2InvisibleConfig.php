<?php
/**
 * Copyright 2026 Adobe
 * All Rights Reserved.
 */

declare(strict_types=1);

namespace Magento\ReCaptchaWebapiGraphQl\Model\Adapter;

use Magento\ReCaptchaVersion2Invisible\Model\Config as InvisibleConfig;

/**
 * Keeps the core configuration an instance of the deprecated GraphQL interface while that interface exists
 *
 * @deprecated Type against the ReCaptchaUi interface instead
 * @see \Magento\ReCaptchaUi\Model\ReCaptchaConfigInterface
 */
class Version2InvisibleConfig extends InvisibleConfig implements ReCaptchaConfigInterface
{
}
