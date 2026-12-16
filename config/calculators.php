<?php

/*
|--------------------------------------------------------------------------
| Free public calculators — official figures
|--------------------------------------------------------------------------
|
| Update these once a year (usually January) from the official sources listed
| next to each block, then change `checked_on`. The pages show the sources and
| the date, so keep both accurate. All amounts are in Albanian lek (ALL).
|
*/

return [

    // Last review of the calculator pages' wording (shown on pages without official figures).
    'content_updated_on' => '2026-12-16',

    'salary' => [
        'year' => 2026,
        'checked_on' => '2026-12-16',

        // VKM 776/2025 and the Tax Administration notice of 14.01.2026.
        'minimum_wage' => 50_000,

        // Maximum monthly base for social insurance contributions (from 1.1.2026).
        'maximum_social_base' => 186_416,

        // VKM 77/2015, as amended, point 3 (contracts over 87 hours a month).
        // Social insurance is capped at the maximum base; health insurance is not.
        'social_rate_employee' => '0.095',
        'social_rate_employer' => '0.15',
        'health_rate_employee' => '0.017',
        'health_rate_employer' => '0.017',

        // Law 29/2023, art. 22 point 1 (a–c) and art. 23 point 2: monthly personal deduction by gross pay.
        'deductions' => [
            ['up_to' => 50_000, 'deduction' => 50_000],
            ['up_to' => 60_000, 'deduction' => 35_000],
            ['up_to' => null, 'deduction' => 30_000],
        ],

        // Law 29/2023, art. 24 point 1: 13% up to 2,040,000 lek a year (170,000 a month), 23% above.
        'tax_brackets' => [
            ['up_to' => 170_000, 'rate' => '0.13'],
            ['up_to' => null, 'rate' => '0.23'],
        ],

        'sources' => [
            ['label' => 'Ligji nr. 29/2023 “Për tatimin mbi të ardhurat”, i ndryshuar (neni 22, 23, 24)', 'url' => 'https://tatime.gov.al/wp-content/uploads/2026/09/Ligj-Nr.-29-2023-Per-Tatimin-mbi-te-Ardhurat-i-ndryshuar.pdf'],
            ['label' => 'VKM nr. 77, datë 28.1.2015, e përditësuar (kontributet e detyrueshme)', 'url' => 'https://www.issh.gov.al/wp-content/uploads/2026/08/VENDIM-NR.-77-DATE-28.1.2015-PER-KONTRIBUTET-E-DETYRUESHME-DHE-PERFITIMET-NGA-SISTEMI-I-SIGURIMEVE-SHOQERORE-DHE-SIGURIMI-I-KUJDESIT-SHENDETESOR.pdf'],
            ['label' => 'Administrata Tatimore: “Nga 1 janari 2026 rritet paga minimale dhe maksimale” (14.01.2026)', 'url' => 'https://tatime.gov.al/nga-1-janari-2026-rritet-paga-minimale-dhe-maksimale/'],
        ],
    ],

    'inflation' => [
        'checked_on' => '2026-12-16',

        // INSTAT, "Ndryshimet mesatare vjetore të indeksit të çmimeve të konsumit" (total of all items, %).
        // Each value is the average price level of that year compared with the year before.
        'annual_average_change' => [
            2012 => '2.032',
            2013 => '1.938',
            2014 => '1.626',
            2015 => '1.896',
            2016 => '1.275',
            2017 => '1.987',
            2018 => '2.028',
            2019 => '1.411',
            2020 => '1.621',
            2021 => '2.041',
            2022 => '6.725',
            2023 => '4.760',
            2024 => '2.214',
            2025 => '2.230',
        ],

        'sources' => [
            ['label' => 'INSTAT – Ndryshimet mesatare vjetore të indeksit të çmimeve të konsumit (tabela 2)', 'url' => 'https://www.instat.gov.al/media/i0ib21zt/tab-2.xlsx'],
            ['label' => 'INSTAT – Indeksi i Çmimeve të Konsumit', 'url' => 'https://www.instat.gov.al/sq/temat/cmimet/indeksi-i-cmimeve-te-konsumit/'],
        ],
    ],

];
