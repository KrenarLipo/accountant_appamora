<?php

return [

    'common' => [
        'breadcrumb' => 'Calculators',
        'by_team' => 'Prepared by the AppAmora team',
        'checked_on' => 'Figures checked on :date',
        'updated_on' => 'Updated on :date',
        'how_title' => 'How the calculation works',
        'sources_title' => 'Official sources',
        'faq_title' => 'Frequently asked questions',
        'disclaimer_title' => 'Important',
        'cta_title' => 'Know where your money goes every month',
        'cta_text' => 'Accountant shows your income, expenses and budget in one place, and warns you before a budget runs out.',
        'cta_button' => 'Track your expenses and budget for free with Accountant',
        'other_calculators' => 'Other free calculators',
        'invalid' => 'Please check this value.',
        'calculate' => 'Calculate',
        'example_note' => 'Example values — change them and press Calculate.',
    ],

    'index' => [
        'title' => 'Free money calculators for Albania | Accountant',
        'description' => 'Free calculators: net salary in Albania (gross to net), loan and home-loan payments with an amortization table, and inflation from official INSTAT data.',
        'h1' => 'Free money calculators',
        'intro' => 'Quick answers to everyday money questions, based on official Albanian figures. No sign-up needed.',
    ],

    'salary' => [
        'card' => 'From gross to net salary with the 2026 tax and contribution rates.',
        'title' => 'Net salary calculator Albania 2026 – gross to net | Accountant',
        'description' => 'Calculate your net salary in Albania for 2026: income tax (TAP), social and health contributions, and what the job costs the employer. Rates from official sources.',
        'h1' => 'Net salary calculator for Albania (2026)',
        'intro' => 'Enter your monthly gross salary to see the contributions, income tax and net pay of a full-time employee in Albania, plus the total cost for the employer.',
        'how' => [
            'Social insurance: 9.5% of gross pay is paid by the employee and 15% by the employer. It is calculated on at least the minimum wage (50,000 lek) and at most the maximum base (186,416 lek a month in 2026).',
            'Health insurance: 1.7% by the employee and 1.7% by the employer, on the whole gross pay (at least the minimum wage, with no upper limit).',
            'Income tax (TAP): first a monthly personal deduction is subtracted from gross pay — 50,000 lek if pay is up to 50,000, 35,000 lek if it is 50,001–60,000, and 30,000 lek above that. The rest is taxed at 13% up to 170,000 lek a month and 23% above.',
            'Net salary = gross pay − employee social insurance − employee health insurance − income tax. Amounts are rounded to whole lek.',
        ],
        'disclaimer' => 'The result is an estimate for one full-time job (contract over 87 hours a month) with the personal deduction claimed at this employer. It does not include the yearly child or education deductions, part-time rules, several employers, or special regimes. Your payslip may differ; for an official answer ask your employer, an accountant or the Tax Administration.',
        'faq' => [
            ['How much is the minimum wage in Albania in 2026?', 'From 1 January 2026 the national minimum monthly wage is 50,000 lek, according to the decision of the Council of Ministers and the Tax Administration notice of 14 January 2026.'],
            ['Is income tax calculated on gross or net pay?', 'On gross pay. A monthly personal deduction (50,000, 35,000 or 30,000 lek depending on the salary) is subtracted first, and the rest is taxed at 13% up to 170,000 lek and 23% above.'],
            ['Why does social insurance stop growing above 186,416 lek?', 'Social insurance is only charged up to the maximum monthly base, which is 186,416 lek from 1 January 2026. Health insurance has no such limit.'],
            ['Does the calculator include the deduction for children?', 'No. The yearly deduction of 48,000 lek per dependent child under 18 is claimed through the annual income declaration, not on the monthly payslip.'],
        ],
    ],

    'loan' => [
        'card' => 'Monthly payment, total interest and a full amortization table.',
        'title' => 'Loan calculator – monthly payment and interest | Accountant',
        'description' => 'Free loan calculator: see the monthly payment, the total interest and a year-by-year amortization table for any amount, interest rate and term.',
        'h1' => 'Loan calculator',
        'intro' => 'Enter the amount, the yearly interest rate and the term to see your monthly payment, how much interest you pay in total and how the debt goes down every year.',
        'how' => [
            'The calculator uses equal monthly payments (an annuity), the method most banks use for fixed-rate loans.',
            'Each month the interest is the remaining debt × the yearly rate ÷ 12. The rest of the payment repays the debt, so early payments are mostly interest and later payments mostly repayment.',
            'Monthly payment = amount × r × (1 + r)^n ÷ ((1 + r)^n − 1), where r is the monthly rate and n the number of months. With 0% interest the amount is simply divided by the months.',
        ],
        'disclaimer' => 'This is an estimate for a fixed interest rate. Real offers can include fees, insurance, a variable rate or a different repayment method, which change the cost. Compare the full cost in the bank’s official offer before you sign. This is general information, not financial advice.',
        'faq' => [
            ['How is the monthly loan payment calculated?', 'With equal monthly payments: the formula spreads the amount and the interest so that every payment is the same, while the share of interest falls over time.'],
            ['Why do I pay more interest at the start?', 'Interest is charged on the debt that is still open. At the start the debt is largest, so a bigger part of each payment is interest.'],
            ['Does a longer term make the loan cheaper?', 'It lowers the monthly payment but raises the total interest, because you borrow the money for longer. Try both terms in the calculator to compare.'],
            ['Which interest rate should I enter?', 'Enter the yearly rate from the bank’s offer. Also ask for the total cost of the loan, including fees, so you can compare offers fairly.'],
        ],
    ],

    'home-loan' => [
        'card' => 'Monthly payment for a mortgage over 10, 20 or 30 years.',
        'title' => 'Home loan (mortgage) calculator – monthly payment | Accountant',
        'description' => 'Free home loan calculator: monthly mortgage payment, total interest and a yearly amortization table for any price, rate and term.',
        'h1' => 'Home loan calculator',
        'intro' => 'See what a home loan would cost you every month and in total. Change the amount, rate or term to compare scenarios before you talk to the bank.',
        'how' => [
            'Home loans are usually repaid in equal monthly payments over a long term, often 15 to 30 years.',
            'Each month the interest is the remaining debt × the yearly rate ÷ 12; the rest of the payment reduces the debt.',
            'A longer term means a smaller payment but much more interest in total. A bigger down payment reduces both.',
        ],
        'disclaimer' => 'The result is an estimate with a fixed rate. Mortgage offers often include fees, property insurance, valuation costs, or a rate that changes over time. Ask the bank for the full cost and the repayment plan in writing. This is general information, not financial advice.',
        'faq' => [
            ['How much can I borrow for a home?', 'Banks look at your income and other debts. A common rule of thumb is to keep all loan payments within about a third of your net monthly income, but each bank sets its own limits.'],
            ['Is a 30-year loan better than a 20-year loan?', 'The monthly payment is lower over 30 years, but the total interest is much higher. Compare both in the calculator and choose a payment that leaves room in your budget.'],
            ['Fixed or variable interest rate?', 'With a fixed rate the payment stays the same. With a variable rate it can go up or down when market rates change. This calculator assumes a fixed rate.'],
            ['What other costs come with a home loan?', 'Often a bank fee, property valuation, insurance and notary costs. Add them to the total cost when you compare offers.'],
        ],
    ],

    'inflation' => [
        'card' => 'What an amount from a past year is worth in today’s prices.',
        'title' => 'Inflation calculator Albania – what money is worth today | Accountant',
        'description' => 'Free inflation calculator for Albania: how much an amount from a past year is worth in later prices, using INSTAT’s official annual consumer price data.',
        'h1' => 'Inflation calculator for Albania',
        'intro' => 'Find out how much a sum of money from one year is worth in the prices of another year, using the official consumer price data of INSTAT.',
        'how' => [
            'The calculator uses INSTAT’s average yearly change of the consumer price index (all items) for each year.',
            'To move an amount forward, it is multiplied by the price change of every year in between. To move it back, it is divided instead.',
            'Example: if prices rose 2.2% in 2024 and 2.2% in 2025, 100,000 lek of 2023 is worth about 104,500 lek in 2025 prices.',
        ],
        'disclaimer' => 'The result uses yearly averages for the whole basket of goods and services, so your own costs (for example rent or food) may have changed by more or less. It is an estimate for information only.',
        'faq' => [
            ['What is inflation?', 'Inflation is the general rise of prices over time. When prices rise, the same amount of money buys less.'],
            ['Where does the data come from?', 'From INSTAT, Albania’s Institute of Statistics: the average yearly change of the consumer price index (CPI) for all items.'],
            ['What was inflation in Albania in 2025?', 'According to INSTAT, the average increase of consumer prices in 2025 was 2.2%, the same as in 2024.'],
            ['How can I protect my savings from inflation?', 'Know where your money goes, keep a budget, and compare the interest you earn with inflation. If savings earn less than inflation, their buying power falls.'],
        ],
    ],

];
