<?php

declare(strict_types=1);

namespace Webmonks\IndiaToolkit;

use DateTimeImmutable;
use DateTimeInterface;
use InvalidArgumentException;

/** Indian financial year: 1 April to 31 March. */
final class FinancialYear
{
    private int $startYear;

    private function __construct(int $startYear)
    {
        $this->startYear = $startYear;
    }

    /** Uses the date as written in its own timezone. Defaults to today in India. */
    public static function forDate(?DateTimeInterface $date = null): self
    {
        $date = $date ?? new DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata'));
        $year = (int) $date->format('Y');

        return new self((int) $date->format('n') >= 4 ? $year : $year - 1);
    }

    /** Parses "2025-26". */
    public static function parse(string $label): self
    {
        if (! preg_match('/^(\d{4})-(\d{2})$/D', $label, $m) || ((int) $m[1] + 1) % 100 !== (int) $m[2]) {
            throw new InvalidArgumentException("Not a financial year: {$label}");
        }

        return new self((int) $m[1]);
    }

    /** "2025-26" */
    public function label(): string
    {
        return sprintf('%04d-%02d', $this->startYear, ($this->startYear + 1) % 100);
    }

    public function start(): DateTimeImmutable
    {
        return new DateTimeImmutable($this->startYear.'-04-01 00:00:00', new \DateTimeZone('Asia/Kolkata'));
    }

    /** Last day of the year, at midnight. */
    public function end(): DateTimeImmutable
    {
        return new DateTimeImmutable(($this->startYear + 1).'-03-31 00:00:00', new \DateTimeZone('Asia/Kolkata'));
    }

    public function next(): self
    {
        return new self($this->startYear + 1);
    }

    public function previous(): self
    {
        return new self($this->startYear - 1);
    }
}
