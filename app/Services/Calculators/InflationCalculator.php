<?php

namespace App\Services\Calculators;

use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use InvalidArgumentException;

/**
 * Moves an amount between years with INSTAT's annual average consumer price changes
 * (config/calculators.php). Works in both directions: an earlier amount in later prices, or back.
 */
class InflationCalculator
{
    /**
     * @param  array<int, string>  $annualAverageChange  year => % change of that year's average prices vs the year before
     */
    public function __construct(private array $annualAverageChange) {}

    public static function fromConfig(): self
    {
        return new self(config('calculators.inflation.annual_average_change'));
    }

    public function firstYear(): int
    {
        return min(array_keys($this->annualAverageChange)) - 1;
    }

    public function lastYear(): int
    {
        return max(array_keys($this->annualAverageChange));
    }

    /**
     * @return list<int>
     */
    public function years(): array
    {
        return range($this->firstYear(), $this->lastYear());
    }

    /**
     * @return array{amount: string, from_year: int, to_year: int, result: string, change_percent: string, years: list<array{year: int, change: string}>}
     */
    public function calculate(string $amount, int $fromYear, int $toYear): array
    {
        foreach ([$fromYear, $toYear] as $year) {
            if ($year < $this->firstYear() || $year > $this->lastYear()) {
                throw new InvalidArgumentException("No price data for {$year}.");
            }
        }

        $factor = $this->priceLevel($toYear)->dividedBy($this->priceLevel($fromYear), 12, RoundingMode::HalfUp);
        $steps = $fromYear === $toYear ? [] : array_map(
            fn (int $year) => ['year' => $year, 'change' => $this->annualAverageChange[$year]],
            range(min($fromYear, $toYear) + 1, max($fromYear, $toYear)),
        );

        return [
            'amount' => (string) BigDecimal::of($amount)->toScale(2, RoundingMode::HalfUp),
            'from_year' => $fromYear,
            'to_year' => $toYear,
            'result' => (string) BigDecimal::of($amount)->multipliedBy($factor)->toScale(2, RoundingMode::HalfUp),
            'change_percent' => (string) $factor->minus(1)->multipliedBy(100)->toScale(1, RoundingMode::HalfUp),
            'years' => $steps,
        ];
    }

    /**
     * Average price level of a year, with the first year in the data as 1.
     */
    private function priceLevel(int $year): BigDecimal
    {
        $level = BigDecimal::one();

        for ($current = $this->firstYear() + 1; $current <= $year; $current++) {
            $level = $level->multipliedBy(BigDecimal::one()->plus(BigDecimal::of($this->annualAverageChange[$current])->dividedBy(100, 12, RoundingMode::HalfUp)));
        }

        return $level;
    }
}
