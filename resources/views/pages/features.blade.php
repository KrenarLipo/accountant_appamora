<x-layouts.public :title="__('Features')" :description="__('Expense tracking, monthly budgets with alerts, a clear dashboard, personal and business workspaces, and a full change history.')">
    <section class="mx-auto max-w-4xl px-4 py-16 sm:px-6">
        <h1 class="text-4xl font-bold tracking-tight text-ink">{{ __('What Accountant does') }}</h1>
        <p class="mt-4 text-lg text-slate-600">{{ __('A trustworthy record of your money first. Clear insight on top.') }}</p>

        <div class="mt-12 flex flex-col gap-10">
            @foreach ([
                [__('Accounts and transactions'), [
                    __('Cash, bank, card, wallet and savings accounts with opening balances'),
                    __('Income, expenses and transfers — transfers never inflate your spending'),
                    __('Merchant, category, date and notes on every transaction'),
                    __('Search, filter by date, account, category or type'),
                ]],
                [__('Categories'), [
                    __('Starter categories for personal or business use'),
                    __('Add, rename and colour your own'),
                    __('Safe deletion: move existing transactions to another category first'),
                ]],
                [__('Budgets and alerts'), [
                    __('One overall monthly budget and one per category'),
                    __('Alerts at the thresholds you choose (for example 70%, 90%, 100%)'),
                    __('Each alert is sent only once per month — no spam'),
                    __('In-app notifications and email'),
                ]],
                [__('Dashboard'), [
                    __('Income, expenses and net result for any month'),
                    __('Comparison with the previous month'),
                    __('Six-month trend chart and spending by category'),
                    __('Live balance of every account and top merchants'),
                ]],
                [__('Calendar, profit and alerts'), [
                    __('Daily calendar of income and expenses — add or edit any day'),
                    __('Money earned back on an expense shows profit or loss'),
                    __('A normal monthly amount per category, with an alert when it goes too far over or under'),
                    __('Optional plain-language explanation of each alert by AI'),
                ]],
                [__('Excel import and export'), [
                    __('Import your existing numbers from an Excel template'),
                    __('Row-by-row preview with duplicate protection'),
                    __('Export to Excel or CSV with a summary sheet'),
                ]],
                [__('Workspaces and roles'), [
                    __('Separate Personal and Business workspaces'),
                    __('Roles: Owner, Admin, Finance Manager, Contributor, Viewer'),
                    __('Every change logged with who made it'),
                ]],
            ] as [$title, $items])
                <div>
                    <h2 class="text-2xl font-semibold text-ink">{{ $title }}</h2>
                    <ul class="mt-4 grid gap-2 sm:grid-cols-2">
                        @foreach ($items as $item)
                            <li class="flex gap-2 rounded-lg bg-slate-50 p-3 text-sm text-slate-700">
                                <span class="mt-0.5 text-brand-600" aria-hidden="true">✓</span>{{ $item }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>

        <div class="mt-14 rounded-2xl bg-brand-50 p-8">
            <h2 class="text-xl font-semibold text-ink">{{ __('Coming next') }}</h2>
            <p class="mt-2 text-slate-600">{{ __('Team invitations, recurring transactions, receipt uploads, and AI-written monthly summaries that explain your numbers in plain language.') }}</p>
        </div>
    </section>
</x-layouts.public>
