<?php

declare(strict_types=1);

namespace Webmonks\IndiaToolkit;

use InvalidArgumentException;

/** Pass decimal strings (as databases return them) to keep large amounts exact. */
final class Rupees
{
    private const ONES = [
        '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve',
        'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen',
    ];

    private const TENS = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

    /**
     * 120000.50 => "One Lakh Twenty Thousand Rupees and Fifty Paise Only".
     *
     * @param int|float|string $amount
     */
    public static function inWords($amount): string
    {
        [$negative, $rupees, $paise] = self::parse($amount);

        $parts = [];
        if ($rupees > 0 || $paise === 0) {
            $parts[] = self::words($rupees).($rupees === 1 ? ' Rupee' : ' Rupees');
        }
        if ($paise > 0) {
            $parts[] = self::words($paise).($paise === 1 ? ' Paisa' : ' Paise');
        }

        return ($negative ? 'Minus ' : '').implode(' and ', $parts).' Only';
    }

    /**
     * 1234567.5 => "12,34,567.50".
     *
     * @param int|float|string $amount
     */
    public static function format($amount): string
    {
        [$negative, $rupees, $paise] = self::parse($amount);

        $digits = (string) $rupees;
        $head = substr($digits, 0, -3);
        if ($head !== '' && $head !== false) {
            $digits = preg_replace('/\B(?=(\d{2})+$)/', ',', $head).','.substr($digits, -3);
        }

        return sprintf('%s%s.%02d', $negative ? '-' : '', $digits, $paise);
    }

    /**
     * @param int|float|string $amount
     *
     * @return array{0: bool, 1: int, 2: int}
     */
    private static function parse($amount): array
    {
        $text = is_float($amount) ? number_format($amount, 2, '.', '') : trim((string) $amount);

        // 16 digits leaves room for the rounding carry in a 64-bit integer.
        if (! preg_match('/^(-?)(\d{1,16})(?:\.(\d+))?$/D', $text, $m)) {
            throw new InvalidArgumentException("Not a valid amount: {$text}");
        }

        $fraction = str_pad($m[3] ?? '', 3, '0');
        $total = (int) $m[2] * 100 + (int) substr($fraction, 0, 2) + ($fraction[2] >= '5' ? 1 : 0);

        return [$m[1] === '-' && $total > 0, intdiv($total, 100), $total % 100];
    }

    private static function words(int $number): string
    {
        if ($number === 0) {
            return 'Zero';
        }

        $parts = [];
        foreach ([10000000 => 'Crore', 100000 => 'Lakh', 1000 => 'Thousand', 100 => 'Hundred'] as $size => $name) {
            if ($number >= $size) {
                $parts[] = self::words(intdiv($number, $size)).' '.$name;
                $number %= $size;
            }
        }

        if ($number >= 20) {
            $parts[] = self::TENS[intdiv($number, 10)];
            $number %= 10;
        }
        if ($number > 0) {
            $parts[] = self::ONES[$number];
        }

        return implode(' ', $parts);
    }
}
