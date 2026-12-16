<?php

namespace App\Services\Calculators;

use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;

/**
 * Gross-to-net monthly salary for a full-time employee in Albania (contract over 87 hours a month),
 * using the rates in config/calculators.php. Amounts are rounded to whole lek.
 */
class NetSalaryCalculator
{
    /**
     * @param  array{minimum_wage: int, maximum_social_base: int, social_rate_employee: string, social_rate_employer: string, health_rate_employee: string, health_rate_employer: string, deductions: list<array{up_to: int|null, deduction: int}>, tax_brackets: list<array{up_to: int|null, rate: string}>}  $rules
     */
    public function __construct(private array $rules) {}

    public static function fromConfig(): self
    {
        return new self(config('calculators.salary'));
    }

    /**
     * @return array{gross: int, social_base: int, health_base: int, social_employee: int, health_employee: int, deduction: int, taxable: int, income_tax: int, net: int, social_employer: int, health_employer: int, employer_cost: int, below_minimum_wage: bool}
     */
    public function calculate(int $gross): array
    {
        $socialBase = min(max($gross, $this->rules['minimum_wage']), $this->rules['maximum_social_base']);
        $healthBase = max($gross, $this->rules['minimum_wage']);

        $socialEmployee = $this->percentOf($socialBase, $this->rules['social_rate_employee']);
        $healthEmployee = $this->percentOf($healthBase, $this->rules['health_rate_employee']);
        $socialEmployer = $this->percentOf($socialBase, $this->rules['social_rate_employer']);
        $healthEmployer = $this->percentOf($healthBase, $this->rules['health_rate_employer']);

        $deduction = $this->deductionFor($gross);
        $taxable = max(0, $gross - $deduction);
        $incomeTax = $this->incomeTax($taxable);

        return [
            'gross' => $gross,
            'social_base' => $socialBase,
            'health_base' => $healthBase,
            'social_employee' => $socialEmployee,
            'health_employee' => $healthEmployee,
            'deduction' => $deduction,
            'taxable' => $taxable,
            'income_tax' => $incomeTax,
            'net' => $gross - $socialEmployee - $healthEmployee - $incomeTax,
            'social_employer' => $socialEmployer,
            'health_employer' => $healthEmployer,
            'employer_cost' => $gross + $socialEmployer + $healthEmployer,
            'below_minimum_wage' => $gross < $this->rules['minimum_wage'],
        ];
    }

    private function deductionFor(int $gross): int
    {
        foreach ($this->rules['deductions'] as $band) {
            if ($band['up_to'] === null || $gross <= $band['up_to']) {
                return $band['deduction'];
            }
        }

        return 0;
    }

    private function incomeTax(int $taxable): int
    {
        $tax = BigDecimal::zero();
        $lowerLimit = 0;

        foreach ($this->rules['tax_brackets'] as $bracket) {
            $upperLimit = $bracket['up_to'] ?? PHP_INT_MAX;
            $inBracket = max(0, min($taxable, $upperLimit) - $lowerLimit);
            $tax = $tax->plus(BigDecimal::of($inBracket)->multipliedBy($bracket['rate']));
            $lowerLimit = $upperLimit;

            if ($taxable <= $upperLimit) {
                break;
            }
        }

        return $tax->toScale(0, RoundingMode::HalfUp)->toInt();
    }

    private function percentOf(int $amount, string $rate): int
    {
        return BigDecimal::of($amount)->multipliedBy($rate)->toScale(0, RoundingMode::HalfUp)->toInt();
    }
}
