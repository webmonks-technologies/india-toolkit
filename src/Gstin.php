<?php

declare(strict_types=1);

namespace Webmonks\IndiaToolkit;

/**
 * GSTIN of a regular taxpayer: state code, PAN, entity digit, "Z", check character.
 * UIN, TDS and TCS registrations use other layouts and are not accepted.
 */
final class Gstin
{
    /** 25 and 28 are retired codes that older GSTINs still carry. */
    public const STATES = [
        '01' => 'Jammu and Kashmir', '02' => 'Himachal Pradesh', '03' => 'Punjab', '04' => 'Chandigarh',
        '05' => 'Uttarakhand', '06' => 'Haryana', '07' => 'Delhi', '08' => 'Rajasthan', '09' => 'Uttar Pradesh',
        '10' => 'Bihar', '11' => 'Sikkim', '12' => 'Arunachal Pradesh', '13' => 'Nagaland', '14' => 'Manipur',
        '15' => 'Mizoram', '16' => 'Tripura', '17' => 'Meghalaya', '18' => 'Assam', '19' => 'West Bengal',
        '20' => 'Jharkhand', '21' => 'Odisha', '22' => 'Chhattisgarh', '23' => 'Madhya Pradesh', '24' => 'Gujarat',
        '25' => 'Daman and Diu', '26' => 'Dadra and Nagar Haveli and Daman and Diu', '27' => 'Maharashtra',
        '28' => 'Andhra Pradesh (before division)', '29' => 'Karnataka', '30' => 'Goa', '31' => 'Lakshadweep',
        '32' => 'Kerala', '33' => 'Tamil Nadu', '34' => 'Puducherry', '35' => 'Andaman and Nicobar Islands',
        '36' => 'Telangana', '37' => 'Andhra Pradesh', '38' => 'Ladakh', '97' => 'Other Territory',
    ];

    private const CHARS = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';

    public static function normalize(?string $gstin): string
    {
        return strtoupper(trim((string) $gstin));
    }

    /** Checks the layout, the state code and the check character. */
    public static function isValid(?string $gstin): bool
    {
        $gstin = self::normalize($gstin);

        return preg_match('/^\d{2}[A-Z]{5}\d{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/D', $gstin) === 1
            && isset(self::STATES[substr($gstin, 0, 2)])
            && self::checkCharacter(substr($gstin, 0, 14)) === $gstin[14];
    }

    public static function stateCode(?string $gstin): ?string
    {
        return self::isValid($gstin) ? substr(self::normalize($gstin), 0, 2) : null;
    }

    public static function stateName(?string $gstin): ?string
    {
        $code = self::stateCode($gstin);

        return $code === null ? null : self::STATES[$code];
    }

    public static function pan(?string $gstin): ?string
    {
        return self::isValid($gstin) ? substr(self::normalize($gstin), 2, 10) : null;
    }

    private static function checkCharacter(string $first14): string
    {
        $sum = 0;
        for ($i = 0; $i < 14; $i++) {
            $product = (int) strpos(self::CHARS, $first14[$i]) * ($i % 2 + 1);
            $sum += intdiv($product, 36) + $product % 36;
        }

        return self::CHARS[(36 - $sum % 36) % 36];
    }
}
