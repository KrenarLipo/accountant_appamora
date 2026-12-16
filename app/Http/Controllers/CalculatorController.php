<?php

namespace App\Http\Controllers;

use App\Services\Calculators\InflationCalculator;
use App\Services\Calculators\LoanCalculator;
use App\Services\Calculators\NetSalaryCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View as ViewFactory;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Illuminate\View\View;

/**
 * Free public calculators. They work with plain GET forms, so every result has a shareable URL
 * and the page shows a worked example before anyone types anything.
 */
class CalculatorController extends Controller
{
    public function index(): View
    {
        return view('calculators.index');
    }

    public function salary(Request $request): View
    {
        [$form, $values] = $this->input($request, ['gross' => 100_000], [
            'gross' => ['required', 'integer', 'min:0', 'max:100000000'],
        ]);

        return view('calculators.salary', [
            'form' => $form,
            'result' => NetSalaryCalculator::fromConfig()->calculate((int) $values['gross']),
            'rules' => config('calculators.salary'),
        ]);
    }

    public function loan(Request $request): View
    {
        return $this->loanPage($request, 'loan', ['amount' => 1_000_000, 'rate' => 7, 'years' => 5]);
    }

    public function homeLoan(Request $request): View
    {
        return $this->loanPage($request, 'home-loan', ['amount' => 10_000_000, 'rate' => 5, 'years' => 20]);
    }

    public function inflation(Request $request): View
    {
        $calculator = InflationCalculator::fromConfig();
        $years = $calculator->years();

        [$form, $values] = $this->input($request, ['amount' => 100_000, 'from' => 2020, 'to' => $calculator->lastYear()], [
            'amount' => ['required', 'numeric', 'gt:0', 'max:1000000000000'],
            'from' => ['required', 'integer', 'in:'.implode(',', $years)],
            'to' => ['required', 'integer', 'in:'.implode(',', $years)],
        ]);

        return view('calculators.inflation', [
            'form' => $form,
            'years' => $years,
            'result' => $calculator->calculate((string) $values['amount'], (int) $values['from'], (int) $values['to']),
            'data' => config('calculators.inflation'),
        ]);
    }

    /**
     * @param  array{amount: int, rate: int, years: int}  $defaults
     */
    private function loanPage(Request $request, string $variant, array $defaults): View
    {
        [$form, $values] = $this->input($request, $defaults, [
            'amount' => ['required', 'numeric', 'gt:0', 'max:10000000000'],
            'rate' => ['required', 'numeric', 'min:0', 'max:50'],
            'years' => ['required', 'integer', 'min:1', 'max:40'],
        ]);

        return view('calculators.loan', [
            'variant' => $variant,
            'form' => $form,
            'result' => (new LoanCalculator)->calculate((string) $values['amount'], (string) $values['rate'], (int) $values['years'] * 12),
        ]);
    }

    /**
     * Values to show in the form and values to calculate with. Invalid input stays in the form, marked
     * with a translated error, while the worked example is calculated instead.
     *
     * @param  array<string, int|float|string>  $defaults
     * @param  array<string, list<string>>  $rules
     * @return array{0: array<string, mixed>, 1: array<string, mixed>}
     */
    private function input(Request $request, array $defaults, array $rules): array
    {
        $submitted = $request->only(array_keys($rules));

        if ($submitted === []) {
            return [$defaults, $defaults];
        }

        $validator = Validator::make($submitted, $rules);

        if ($validator->fails()) {
            $messages = new MessageBag;

            foreach ($validator->errors()->keys() as $field) {
                $messages->add($field, __('calculators.common.invalid'));
            }

            ViewFactory::share('errors', (new ViewErrorBag)->put('default', $messages));

            return [array_merge($defaults, $submitted), $defaults];
        }

        return [$validator->validated(), $validator->validated()];
    }
}
