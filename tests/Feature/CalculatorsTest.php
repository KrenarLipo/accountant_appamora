<?php

namespace Tests\Feature;

use App\Services\Calculators\InflationCalculator;
use App\Services\Calculators\LoanCalculator;
use App\Services\Calculators\NetSalaryCalculator;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class CalculatorsTest extends TestCase
{
    /**
     * Expected values worked out by hand from Law 29/2023 (art. 22–24) and VKM 77/2015 with the 2026 limits.
     */
    #[TestWith([50_000, 4_750, 850, 0, 44_400])]
    #[TestWith([55_000, 5_225, 935, 2_600, 46_240])]
    #[TestWith([100_000, 9_500, 1_700, 9_100, 79_700])]
    #[TestWith([250_000, 17_710, 4_250, 33_600, 194_440])]
    public function test_net_salary_follows_the_2026_albanian_rules(int $gross, int $social, int $health, int $tax, int $net): void
    {
        $result = NetSalaryCalculator::fromConfig()->calculate($gross);

        $this->assertSame($social, $result['social_employee']);
        $this->assertSame($health, $result['health_employee']);
        $this->assertSame($tax, $result['income_tax']);
        $this->assertSame($net, $result['net']);
    }

    public function test_social_insurance_is_capped_but_health_insurance_is_not(): void
    {
        $result = NetSalaryCalculator::fromConfig()->calculate(250_000);

        $this->assertSame(186_416, $result['social_base']);
        $this->assertSame(250_000, $result['health_base']);
        $this->assertSame(250_000 + 27_962 + 4_250, $result['employer_cost']);
    }

    public function test_contributions_use_the_minimum_wage_when_the_salary_is_below_it(): void
    {
        $result = NetSalaryCalculator::fromConfig()->calculate(40_000);

        $this->assertTrue($result['below_minimum_wage']);
        $this->assertSame(4_750, $result['social_employee']);
        $this->assertSame(0, $result['income_tax']);
        $this->assertSame(34_400, $result['net']);
    }

    public function test_a_loan_is_repaid_in_equal_monthly_payments(): void
    {
        $result = (new LoanCalculator)->calculate('1000000', '6', 12);

        $this->assertSame('86066.43', $result['monthly_payment']);
        $this->assertSame('1032797.15', $result['total_paid']);
        $this->assertSame('32797.15', $result['total_interest']);
        $this->assertCount(12, $result['schedule']);
        $this->assertSame('0.00', end($result['schedule'])['balance']);
        $this->assertCount(1, $result['yearly']);
    }

    public function test_an_interest_free_loan_splits_the_amount_evenly(): void
    {
        $result = (new LoanCalculator)->calculate('12000', '0', 12);

        $this->assertSame('1000.00', $result['monthly_payment']);
        $this->assertSame('0.00', $result['total_interest']);
    }

    public function test_inflation_moves_an_amount_forward_and_back_in_time(): void
    {
        $calculator = InflationCalculator::fromConfig();

        $forward = $calculator->calculate('100000', 2023, 2025);
        $this->assertSame('104493.37', $forward['result']);
        $this->assertSame('4.5', $forward['change_percent']);
        $this->assertSame([2024, 2025], array_column($forward['years'], 'year'));

        $this->assertSame('95699.85', $calculator->calculate('100000', 2025, 2023)['result']);
        $this->assertSame('100000.00', $calculator->calculate('100000', 2020, 2020)['result']);
    }

    public function test_inflation_data_covers_2011_to_2025_only(): void
    {
        $calculator = InflationCalculator::fromConfig();

        $this->assertSame(2011, $calculator->firstYear());
        $this->assertSame(2025, $calculator->lastYear());
        $this->expectException(InvalidArgumentException::class);
        $calculator->calculate('100', 2005, 2025);
    }

    #[TestWith(['/calculators/net-salary', 'Net salary calculator', '79,700 lek'])]
    #[TestWith(['/sq/llogarit-pagen-neto', 'Llogarit pagën neto', '79.700 lekë'])]
    #[TestWith(['/calculators/net-salary?gross=250000', 'Net salary calculator', '194,440 lek'])]
    #[TestWith(['/calculators/loan?amount=1000000&rate=6&years=1', 'Loan calculator', '86,066.43'])]
    #[TestWith(['/sq/kalkulator-kredie?amount=1000000&rate=6&years=1', 'Kalkulator kredie', '86.066,43'])]
    #[TestWith(['/sq/kalkulator-kredie-per-shtepi', 'Kalkulator kredie për shtëpi', 'Tabela e amortizimit'])]
    #[TestWith(['/calculators/inflation?amount=100000&from=2023&to=2025', 'Inflation calculator', '104,493.37 lek'])]
    #[TestWith(['/sq/kalkulator-inflacioni?amount=100000&from=2023&to=2025', 'Kalkulator inflacioni', '104.493,37 lekë'])]
    public function test_calculator_pages_show_the_result_in_the_page_language(string $url, string $heading, string $result): void
    {
        $this->get($url)
            ->assertOk()
            ->assertSee($heading)
            ->assertSee($result)
            ->assertSee('"@type":"FAQPage"', false);
    }

    public function test_calculator_pages_cite_their_sources_and_link_both_languages(): void
    {
        $this->get('/sq/llogarit-pagen-neto')
            ->assertOk()
            ->assertSee('<html lang="sq"', false)
            ->assertSee('tatime.gov.al', false)
            ->assertSee('hreflang="en" href="'.url('/calculators/net-salary').'"', false)
            ->assertSee('Ndiq shpenzimet dhe buxhetin falas me Accountant');
    }

    public function test_invalid_calculator_input_shows_an_error_and_the_example(): void
    {
        $this->get('/calculators/loan?amount=abc&rate=7&years=5')
            ->assertOk()
            ->assertSee(__('calculators.common.invalid'))
            ->assertSee('19,801.20');
    }

    public function test_the_hub_lists_every_calculator_and_the_sitemap_includes_them(): void
    {
        $this->get('/sq/kalkulatore')
            ->assertOk()
            ->assertSee(url('/sq/llogarit-pagen-neto'), false)
            ->assertSee(url('/sq/kalkulator-kredie-per-shtepi'), false)
            ->assertSee(url('/sq/kalkulator-inflacioni'), false);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee(url('/calculators/net-salary'), false)
            ->assertSee(url('/sq/kalkulator-inflacioni'), false);
    }
}
