# Magento_ReCaptchaWebapiGraphQl module

Google reCAPTCHA ensures that a human being, rather than a computer (or "bot"), is interacting with your website. Unlike the standard Magento CAPTCHA, Google reCAPTCHA provides enhanced security with a selection of different display options and methods. Additional website traffic information is available in the dashboard of your Google reCAPTCHA account.

This module provides the GraphQl implementation of reCAPTCHA.

For more information, see the [reCAPTCHA documentation](https://experienceleague.adobe.com/en/docs/commerce-admin/systems/security/captcha/security-google-recaptcha).

## Legacy configuration interface

The deprecated [`Magento\ReCaptchaWebapiGraphQl\Model\Adapter\ReCaptchaConfigInterface`](Model/Adapter/ReCaptchaConfigInterface.php) extends `Magento\ReCaptchaUi\Model\ReCaptchaConfigInterface`. Custom implementations of the deprecated interface already satisfy the UI contract. To remove the GraphQL package dependency, implement the UI interface directly.

For v2 checkbox, v2 invisible and v3 invisible, the configuration object Magento supplies depends on the module state.

| `Magento_ReCaptchaWebapiGraphQl` | What Magento injects |
| --- | --- |
| Enabled | The [DI preferences](etc/di.xml) select adapters that implement both interfaces. Plugins and type hints on the deprecated interface keep working. |
| Disabled, package still installed | Magento injects the base `Config` objects. The old interface still loads, but its plugins no longer run on these objects. Passing one to a parameter that requires the old interface raises `TypeError`. |
| Package absent | The providers work through the UI interface. The old interface is unavailable. |

To support all three setups, [migrate plugin targets and PHP type hints to the UI interface](../ReCaptchaUi/README.md#migrating-a-plugin).
