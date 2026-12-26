<?php

declare(strict_types=1);

namespace Webmonks\IndiaToolkit;

final class Gst
{
    /**
     * GST on a taxable value. Same state: CGST + SGST at half the rate each.
     * Different states: IGST at the full rate. Each component is rounded to paise.
     *
     * @return array{cgst: float, sgst: float, igst: float, total: float}
     */
    public static function calculate(float $taxable, float $rate, string $supplierState, string $placeOfSupply): array
    {
        if ($supplierState !== $placeOfSupply) {
            $igst = round($taxable * $rate / 100, 2);

            return ['cgst' => 0.0, 'sgst' => 0.0, 'igst' => $igst, 'total' => $igst];
        }

        $half = round($taxable * $rate / 200, 2);

        return ['cgst' => $half, 'sgst' => $half, 'igst' => 0.0, 'total' => round($half * 2, 2)];
    }
}
