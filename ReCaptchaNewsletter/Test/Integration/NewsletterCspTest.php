<?php
/**
 * Copyright © Mage-OS. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace Magento\ReCaptchaNewsletter\Test\Integration;

use DOMDocument;
use DOMElement;
use DOMXPath;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\AppIsolation;
use Magento\TestFramework\Fixture\Cache;
use Magento\TestFramework\Fixture\Config;
use Magento\TestFramework\TestCase\AbstractController;

#[AppArea('frontend')]
#[AppIsolation(true)]
class NewsletterCspTest extends AbstractController
{
    #[Config('recaptcha_frontend/type_for/newsletter', 'invisible', 'store', 'default')]
    #[Config('recaptcha_frontend/type_for/newsletter', 'invisible', 'website', 'base')]
    #[Config('recaptcha_frontend/type_invisible/public_key', 'test_public_key', 'website', 'base')]
    #[Config('recaptcha_frontend/type_invisible/private_key', 'test_private_key', 'website', 'base')]
    #[Config('csp/mode/storefront/report_only', '0', 'store', 'default')]
    #[Config('csp/policies/storefront/scripts/inline', '0', 'store', 'default')]
    #[Cache('full_page', false)]
    #[Cache('block_html', false)]
    public function testRelocationScriptIsAuthorizedByEnforcingPolicy(): void
    {
        $this->dispatch('cms/index/index');
        $response = $this->getResponse();
        self::assertSame(200, $response->getHttpResponseCode());

        $document = new DOMDocument();
        self::assertTrue($document->loadHTML($response->getBody(), LIBXML_NOERROR | LIBXML_NOWARNING));
        $xpath = new DOMXPath($document);
        $scripts = $xpath->query(
            '//script[contains(., "appendTo(") and contains(., "#newsletter-validate-detail")]'
        );
        self::assertNotFalse($scripts);
        self::assertCount(1, $scripts);
        $script = $scripts->item(0);
        self::assertInstanceOf(DOMElement::class, $script);
        self::assertStringContainsString(
            "$('#recaptcha-" . sha1('recaptcha-newsletter') . "-container').appendTo('#newsletter-validate-detail')",
            $script->textContent
        );
        $nonce = $script->getAttribute('nonce');
        self::assertNotSame('', $nonce, 'The newsletter relocation script must have a CSP nonce.');

        $header = $response->getHeader('Content-Security-Policy');
        self::assertNotFalse($header, 'An enforcing CSP response header is required.');
        self::assertSame(1, preg_match('/(?:^|;)\s*script-src\s+([^;]+)/', $header->getFieldValue(), $matches));
        self::assertStringNotContainsString("'unsafe-inline'", $matches[1]);
        self::assertContains("'nonce-" . $nonce . "'", preg_split('/\s+/', trim($matches[1])));
    }
}
