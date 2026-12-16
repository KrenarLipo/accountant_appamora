<?php

namespace App\Services\Calculators;

use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;

/**
 * Fixed-rate loan with equal monthly payments (annuity), as banks usually quote it.
 * Amounts are rounded to 2 decimals; the last payment absorbs the rounding difference.
 */
class LoanCalculator
{
    /**
     * @return array{monthly_payment: string, total_paid: string, total_interest: string, months: int, schedule: list<array{month: int, payment: string, principal: string, interest: string, balance: string}>, yearly: list<array{year: int, paid: string, principal: string, interest: string, balance: string}>}
     */
    public function calculate(string $amount, string $annualRatePercent, int $months): array
    {
        $principal = BigDecimal::of($amount);
        $monthlyRate = BigDecimal::of($annualRatePercent)->dividedBy(1200, 12, RoundingMode::HalfUp);
        $monthlyPayment = $this->monthlyPayment($principal, $monthlyRate, $months);

        $balance = $principal;
        $schedule = [];

        for ($month = 1; $month <= $months; $month++) {
            $interest = $balance->multipliedBy($monthlyRate)->toScale(2, RoundingMode::HalfUp);
            $payment = $month === $months ? $balance->plus($interest) : $monthlyPayment;
            $principalPart = $payment->minus($interest);
            $balance = $balance->minus($principalPart);

            $schedule[] = [
                'month' => $month,
                'payment' => (string) $payment,
                'principal' => (string) $principalPart,
                'interest' => (string) $interest,
                'balance' => (string) $balance,
            ];
        }

        $totalPaid = array_reduce($schedule, fn (BigDecimal $sum, array $row) => $sum->plus($row['payment']), BigDecimal::zero());

        return [
            'monthly_payment' => (string) $monthlyPayment,
            'total_paid' => (string) $totalPaid,
            'total_interest' => (string) $totalPaid->minus($principal),
            'months' => $months,
            'schedule' => $schedule,
            'yearly' => $this->yearly($schedule),
        ];
    }

    private function monthlyPayment(BigDecimal $principal, BigDecimal $monthlyRate, int $months): BigDecimal
    {
        if ($monthlyRate->isZero()) {
            return $principal->dividedBy($months, 2, RoundingMode::HalfUp);
        }

        $growth = BigDecimal::one()->plus($monthlyRate)->power($months);

        return $principal->multipliedBy($monthlyRate)->multipliedBy($growth)
            ->dividedBy($growth->minus(1), 2, RoundingMode::HalfUp);
    }

    /**
     * @param  list<array{month: int, payment: string, principal: string, interest: string, balance: string}>  $schedule
     * @return list<array{year: int, paid: string, principal: string, interest: string, balance: string}>
     */
    private function yearly(array $schedule): array
    {
        return collect($schedule)
            ->chunk(12)
            ->values()
            ->map(fn ($rows, int $index) => [
                'year' => $index + 1,
                'paid' => (string) $rows->reduce(fn (BigDecimal $sum, array $row) => $sum->plus($row['payment']), BigDecimal::zero()),
                'principal' => (string) $rows->reduce(fn (BigDecimal $sum, array $row) => $sum->plus($row['principal']), BigDecimal::zero()),
                'interest' => (string) $rows->reduce(fn (BigDecimal $sum, array $row) => $sum->plus($row['interest']), BigDecimal::zero()),
                'balance' => $rows->last()['balance'],
            ])
            ->all();
    }
}
