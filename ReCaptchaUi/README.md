# Magento_ReCaptchaUi module

Google reCAPTCHA ensures that a human being, rather than a computer (or "bot"), is interacting with your website. Unlike the standard Magento CAPTCHA, Google reCAPTCHA provides enhanced security with a selection of different display options and methods. Additional website traffic information is available in the dashboard of your Google reCAPTCHA account.

This module contains the base UI related to all reCAPTCHA features.

For more information, see the [reCAPTCHA documentation](https://experienceleague.adobe.com/en/docs/commerce-admin/systems/security/captcha/security-google-recaptcha).

## Configuration interface for extensions

The v2 checkbox, v2 invisible and v3 invisible providers all implement [`Magento\ReCaptchaUi\Model\ReCaptchaConfigInterface`](Model/ReCaptchaConfigInterface.php). Use this interface for code that accepts a provider’s configuration, even on stores that use GraphQL.

### Migrating a plugin

Change the plugin target in `etc/di.xml` and keep the existing `<plugin>` declaration.

```diff
-<type name="Magento\ReCaptchaWebapiGraphQl\Model\Adapter\ReCaptchaConfigInterface">
+<type name="Magento\ReCaptchaUi\Model\ReCaptchaConfigInterface">
```

Update the import for the plugin’s `$subject` parameter and any other parameters that accept these configurations.

```diff
-use Magento\ReCaptchaWebapiGraphQl\Model\Adapter\ReCaptchaConfigInterface;
+use Magento\ReCaptchaUi\Model\ReCaptchaConfigInterface;
```

Constructing a provider’s `Config` with `new` bypasses Magento’s dependency injection and plugins. The resulting object satisfies only the UI configuration contract, even when the GraphQL module is enabled.
