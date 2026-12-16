<?php

/**
 * Money guides shown under /guides (English) and /sq/udhezues (Albanian).
 *
 * Each guide's text lives in resources/markdown/guides/{locale}/{key}.md and its title,
 * heading and description in lang/{locale}/guides.php. A guide exists only in the
 * languages listed under "slugs". Change "updated_on" when you edit a guide.
 */
return [
    'guides' => [
        'family-budget' => [
            'slugs' => ['sq' => 'si-te-bej-buxhetin-familjar', 'en' => 'how-to-make-a-family-budget'],
            'calculator' => 'salary-calculator',
            'budget_template' => true,
            'published_on' => '2026-12-16',
            'updated_on' => '2026-12-16',
        ],
        'save-money' => [
            'slugs' => ['sq' => '20-menyra-per-te-kursyer-para', 'en' => '20-ways-to-save-money-every-month'],
            'calculator' => 'loan-calculator',
            'budget_template' => true,
            'published_on' => '2026-12-16',
            'updated_on' => '2026-12-16',
        ],
        'track-expenses' => [
            'slugs' => ['sq' => 'si-te-ndjek-shpenzimet-mujore'],
            'calculator' => 'salary-calculator',
            'budget_template' => true,
            'published_on' => '2026-12-16',
            'updated_on' => '2026-12-16',
        ],
        'inflation' => [
            'slugs' => ['sq' => 'inflacioni-si-ndikon-ne-xhepin-tend'],
            'calculator' => 'inflation-calculator',
            'budget_template' => false,
            'published_on' => '2026-12-16',
            'updated_on' => '2026-12-16',
        ],
        'home-loan' => [
            'slugs' => ['sq' => 'kredi-per-shtepi-cfare-duhet-te-dini'],
            'calculator' => 'home-loan-calculator',
            'budget_template' => false,
            'published_on' => '2026-12-16',
            'updated_on' => '2026-12-16',
        ],
        'small-business-accounting' => [
            'slugs' => ['sq' => 'kontabiliteti-baze-per-biznese-te-vogla'],
            'calculator' => 'salary-calculator',
            'budget_template' => false,
            'published_on' => '2026-12-16',
            'updated_on' => '2026-12-16',
        ],
    ],
];
