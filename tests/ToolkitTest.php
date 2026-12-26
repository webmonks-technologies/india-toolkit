<?php

declare(strict_types=1);

namespace Webmonks\IndiaToolkit\Tests;

use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Webmonks\IndiaToolkit\FinancialYear;
use Webmonks\IndiaToolkit\Gst;
use Webmonks\IndiaToolkit\Gstin;
use Webmonks\IndiaToolkit\Rupees;

final class ToolkitTest extends TestCase
{
    public function test_gstin(): void
    {
        self::assertTrue(Gstin::isValid(' 27aapfu0939f1zv '));
        self::assertSame('27', Gstin::stateCode('27AAPFU0939F1ZV'));
        self::assertSame('Maharashtra', Gstin::stateName('27AAPFU0939F1ZV'));
        self::assertSame('AAPFU0939F', Gstin::pan('27AAPFU0939F1ZV'));

        self::assertFalse(Gstin::isValid('27AAPFU0939F1ZW'), 'wrong check character');
        self::assertFalse(Gstin::isValid('27AAPFU0993F1ZV'), 'swapped digits');
        self::assertFalse(Gstin::isValid('99AAPFU0939F1ZV'), 'unknown state');
        self::assertFalse(Gstin::isValid(null));
        self::assertNull(Gstin::pan('nonsense'));
    }

    public function test_gst_split(): void
    {
        self::assertSame(['cgst' => 90.0, 'sgst' => 90.0, 'igst' => 0.0, 'total' => 180.0], Gst::calculate(1000, 18, '24', '24'));
        self::assertSame(['cgst' => 0.0, 'sgst' => 0.0, 'igst' => 180.0, 'total' => 180.0], Gst::calculate(1000, 18, '24', '27'));
    }

    public function test_amount_in_words(): void
    {
        self::assertSame('Zero Rupees Only', Rupees::inWords(0));
        self::assertSame('One Rupee Only', Rupees::inWords('1.00'));
        self::assertSame('Fifty Paise Only', Rupees::inWords(0.5));
        self::assertSame('One Lakh Twenty Thousand Rupees and Fifty Paise Only', Rupees::inWords('120000.50'));
        self::assertSame('One Hundred Twenty Three Crore Rupees Only', Rupees::inWords(1230000000));
        self::assertSame('Minus Nineteen Rupees and One Paisa Only', Rupees::inWords(-19.01));
        self::assertSame('Two Rupees Only', Rupees::inWords('1.995'));
    }

    public function test_format(): void
    {
        self::assertSame('0.00', Rupees::format(0));
        self::assertSame('999.00', Rupees::format(999));
        self::assertSame('1,000.00', Rupees::format(1000));
        self::assertSame('12,34,567.50', Rupees::format(1234567.5));
        self::assertSame('-1,23,45,67,890.12', Rupees::format('-1234567890.12'));
    }

    public function test_rejects_non_amounts(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Rupees::inWords('12,000');
    }

    public function test_financial_year(): void
    {
        self::assertSame('2025-26', FinancialYear::forDate(new DateTimeImmutable('2026-03-31'))->label());
        self::assertSame('2026-27', FinancialYear::forDate(new DateTimeImmutable('2026-04-01'))->label());
        $year = FinancialYear::parse('1999-00');
        self::assertSame('1999-04-01', $year->start()->format('Y-m-d'));
        self::assertSame('2000-03-31', $year->end()->format('Y-m-d'));
        self::assertSame('2000-01', $year->next()->label());
        self::assertSame('1998-99', $year->previous()->label());
    }

    public function test_rejects_non_consecutive_years(): void
    {
        $this->expectException(InvalidArgumentException::class);
        FinancialYear::parse('2025-27');
    }
}
