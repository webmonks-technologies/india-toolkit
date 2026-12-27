# India Toolkit

[![Version](https://img.shields.io/packagist/v/webmonks/india-toolkit.svg?style=flat-square)](https://packagist.org/packages/webmonks/india-toolkit)
[![Downloads](https://img.shields.io/packagist/dt/webmonks/india-toolkit.svg?style=flat-square)](https://packagist.org/packages/webmonks/india-toolkit)
[![Stars](https://img.shields.io/github/stars/webmonks-technologies/india-toolkit?style=flat-square&label=stars)](https://github.com/webmonks-technologies/india-toolkit)

Small, framework-free PHP helpers for Indian business apps. PHP 7.4 to 8.5, no dependencies, works with any Laravel version.

```bash
composer require webmonks/india-toolkit
```

```php
use Webmonks\IndiaToolkit\{FinancialYear, Gst, Gstin, Rupees};

Gstin::isValid('27AAPFU0939F1ZV');    // true (layout, state code and check character)
Gstin::pan('27AAPFU0939F1ZV');        // "AAPFU0939F"
Gstin::stateName('27AAPFU0939F1ZV');  // "Maharashtra"

Gst::calculate(1000, 18, '24', '24'); // cgst 90, sgst 90, igst 0, total 180
Gst::calculate(1000, 18, '24', '27'); // cgst 0, sgst 0, igst 180, total 180

Rupees::inWords('120000.50');         // "One Lakh Twenty Thousand Rupees and Fifty Paise Only"
Rupees::format('1234567.5');          // "12,34,567.50"

FinancialYear::forDate($date)->label();       // "2025-26"
FinancialYear::parse('2025-26')->start();     // 2025-04-01
```

Laravel validation:

```php
'gstin' => ['nullable', fn ($attribute, $value, $fail) => Gstin::isValid($value) ?: $fail('Enter a valid GSTIN.')],
```

`Gstin` covers regular taxpayers. UIN, TDS and TCS registration numbers use other layouts and return `false`.
A valid check character does not prove that the registration exists or is active.

**[Open the interactive guide](https://webmonks-technologies.github.io/india-toolkit/)** to copy ready-made examples.

MIT licensed.

## About WebMonks Technologies

<a href="https://webmonks.in"><img src="docs/webmonks-technologies.png" alt="WebMonks Technologies" height="48"></a>

[WebMonks Technologies](https://webmonks.in) has built web apps, mobile apps and SaaS products since 2015, from Ahmedabad, India. Need help with a Laravel project? [Get in touch](https://webmonks.in) or email [info@webmonks.in](mailto:info@webmonks.in).

Our other Laravel packages: [Laravel Log Viewer](https://github.com/damku999/LaraLogViewer), [Exception Email](https://github.com/damku999/excptionemail), [Exception Notifier](https://github.com/damku999/exception-notifier), [Laravel Odoo](https://github.com/damku999/laravelodoo), [Webmonks Support](https://github.com/damku999/support), [Laravel 2FA](https://github.com/webmonks-technologies/laravel-2fa), [Laravel API Modules](https://github.com/damku999/laravel-api-modules), [Laravel Document Numbers](https://github.com/webmonks-technologies/laravel-document-numbers), [Laravel Activity Log](https://github.com/webmonks-technologies/laravel-activitylog), [Laravel Encrypted API Logs](https://github.com/webmonks-technologies/laravel-encrypted-api-logs).
