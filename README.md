# India Toolkit

[![Version](https://img.shields.io/packagist/v/webmonks/india-toolkit.svg?style=flat-square)](https://packagist.org/packages/webmonks/india-toolkit)
[![Downloads](https://img.shields.io/packagist/dt/webmonks/india-toolkit.svg?style=flat-square)](https://packagist.org/packages/webmonks/india-toolkit)
[![Stars](https://img.shields.io/github/stars/webmonks-technologies/india-toolkit?style=flat-square&label=stars)](https://github.com/webmonks-technologies/india-toolkit)

Small, framework-free PHP helpers for Indian business apps: GSTIN validation, GST split, amount in words, rupee format and financial years. PHP 7.4 to 8.5, no dependencies, works with any Laravel version or without Laravel.

**[Open the interactive guide](https://webmonks-technologies.github.io/india-toolkit/)** to copy ready-made examples.

**On this page:** [Install](#install) · [GSTIN](#gstin) · [GST split](#gst-split) · [Rupees](#rupees) · [Financial year](#financial-year) · [Laravel recipes](#laravel-recipes) · [Good to know](#good-to-know)

## Install

```bash
composer require webmonks/india-toolkit
```

There is nothing to configure. Every class is in the `Webmonks\IndiaToolkit` namespace:

```php
use Webmonks\IndiaToolkit\{FinancialYear, Gst, Gstin, Rupees};
```

## GSTIN

`isValid()` checks the layout, the state code and the check character, so most typing mistakes are caught.

| Call | Result |
|---|---|
| `Gstin::isValid('27AAPFU0939F1ZV')` | `true` |
| `Gstin::isValid('27AAPFU0939F1ZW')` | `false` (wrong check character) |
| `Gstin::isValid(null)` | `false` |
| `Gstin::normalize(' 27aapfu0939f1zv ')` | `"27AAPFU0939F1ZV"` |
| `Gstin::stateCode('27AAPFU0939F1ZV')` | `"27"` |
| `Gstin::stateName('27AAPFU0939F1ZV')` | `"Maharashtra"` |
| `Gstin::pan('27AAPFU0939F1ZV')` | `"AAPFU0939F"` |

`stateCode()`, `stateName()` and `pan()` return `null` for an invalid GSTIN. `Gstin::STATES` holds every state code and name, ready for a dropdown.

## GST split

Pass the taxable value, the rate, the supplier's state code and the place of supply.

```php
Gst::calculate(1000, 18, '24', '24'); // same state
// ['cgst' => 90.0, 'sgst' => 90.0, 'igst' => 0.0, 'total' => 180.0]

Gst::calculate(1000, 18, '24', '27'); // different states
// ['cgst' => 0.0, 'sgst' => 0.0, 'igst' => 180.0, 'total' => 180.0]
```

Each part is rounded to paise, and `total` is the sum of the rounded parts, so the lines on your invoice always add up.

## Rupees

| Call | Result |
|---|---|
| `Rupees::format('1234567.5')` | `"12,34,567.50"` |
| `Rupees::format(-100000)` | `"-1,00,000.00"` |
| `Rupees::inWords('120000.50')` | `"One Lakh Twenty Thousand Rupees and Fifty Paise Only"` |
| `Rupees::inWords(12500000)` | `"One Crore Twenty Five Lakh Rupees Only"` |
| `Rupees::inWords(1)` | `"One Rupee Only"` |
| `Rupees::inWords('0.50')` | `"Fifty Paise Only"` |
| `Rupees::inWords(0)` | `"Zero Rupees Only"` |

Pass amounts as decimal strings, the way a database returns them, to keep large values exact. Anything that is not a plain number, such as `"1,000"`, throws an `InvalidArgumentException`.

## Financial year

1 April to 31 March.

```php
FinancialYear::forDate(new DateTime('2026-03-31'))->label(); // "2025-26"
FinancialYear::forDate(new DateTime('2026-04-01'))->label(); // "2026-27"
FinancialYear::forDate()->label();                           // today, in India

$year = FinancialYear::parse('2025-26');
$year->start();             // 2025-04-01
$year->end();               // 2026-03-31, at midnight
$year->next()->label();     // "2026-27"
$year->previous()->label(); // "2024-25"
```

`parse()` throws an `InvalidArgumentException` for a label that is not a real year, such as `"2025-27"`.

## Laravel recipes

**Validate a GSTIN**

```php
'gstin' => ['nullable', 'string', fn ($attribute, $value, $fail) => Gstin::isValid($value) ?: $fail('Enter a valid GSTIN.')],
```

**Fill in the state and PAN from the GSTIN**

```php
$customer->gstin = Gstin::normalize($request->gstin);
$customer->state = Gstin::stateName($customer->gstin);
$customer->pan = Gstin::pan($customer->gstin);
```

**Print the total on an invoice**

```blade
₹ {{ \Webmonks\IndiaToolkit\Rupees::format($invoice->total) }}
({{ \Webmonks\IndiaToolkit\Rupees::inWords($invoice->total) }})
```

**Filter by financial year**

```php
$year = FinancialYear::parse($request->year);

Invoice::whereDate('date', '>=', $year->start()->format('Y-m-d'))
    ->whereDate('date', '<=', $year->end()->format('Y-m-d'))
    ->get();
```

## Good to know

- `Gstin` covers regular taxpayers. UIN, TDS and TCS registration numbers use other layouts and return `false`.
- A valid check character does not prove that the registration exists or is active.
- `Gst::calculate()` chooses between CGST with SGST and IGST by comparing the two state codes. SEZ supplies, exports, cess and UTGST need your own rules.

## License

MIT. See [LICENSE.md](LICENSE.md).

## About WebMonks Technologies

<a href="https://webmonks.in"><img src="docs/webmonks-technologies.png" alt="WebMonks Technologies" height="48"></a>

[WebMonks Technologies](https://webmonks.in) has built web apps, mobile apps and SaaS products since 2015, from Ahmedabad, India. Need help with a Laravel project? [Get in touch](https://webmonks.in) or email [info@webmonks.in](mailto:info@webmonks.in).

Our other Laravel packages: [Laravel Log Viewer](https://github.com/damku999/LaraLogViewer), [Exception Email](https://github.com/damku999/excptionemail), [Exception Notifier](https://github.com/damku999/exception-notifier), [Laravel Odoo](https://github.com/damku999/laravelodoo), [Webmonks Support](https://github.com/damku999/support), [Laravel 2FA](https://github.com/webmonks-technologies/laravel-2fa), [Laravel API Modules](https://github.com/damku999/laravel-api-modules), [Laravel Document Numbers](https://github.com/webmonks-technologies/laravel-document-numbers), [Laravel Activity Log](https://github.com/webmonks-technologies/laravel-activitylog), [Laravel Encrypted API Logs](https://github.com/webmonks-technologies/laravel-encrypted-api-logs).

This package also exists for [Go](https://github.com/webmonks-technologies/india-toolkit-go) and [Rust](https://github.com/webmonks-technologies/india-toolkit-rust), and there is a [Filament plugin](https://github.com/webmonks-technologies/filament-india).
