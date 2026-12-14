<?php
/**
 * Copyright 2026 Adobe
 * All Rights Reserved.
 */

declare(strict_types=1);

namespace Magento\ReCaptchaWebapiGraphQl\Model\Adapter;

use Magento\ReCaptchaVersion2Checkbox\Model\Config as CheckboxConfig;

/**
 * Keeps the core configuration an instance of the deprecated GraphQL interface while that interface exists
 *
 * @deprecated Type against the ReCaptchaUi interface instead
 * @see \Magento\ReCaptchaUi\Model\ReCaptchaConfigInterface
 */
class Version2CheckboxConfig extends CheckboxConfig implements ReCaptchaConfigInterface
{
}
