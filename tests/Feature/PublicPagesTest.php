<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    #[TestWith(['/', 'Know where it goes.'])]
    #[TestWith(['/features', 'What Accountant does'])]
    #[TestWith(['/pricing', 'Simple pricing'])]
    public function test_public_pages_are_visible_without_logging_in(string $path, string $heading): void
    {
        $this->get($path)
            ->assertOk()
            ->assertSee('<html lang="en"', false)
            ->assertSee($heading)
            ->assertSee('<link rel="canonical"', false);
    }

    #[TestWith(['/sq', 'Di ku shkojnë paratë.'])]
    #[TestWith(['/sq/features', 'Çfarë bën Accountant'])]
    #[TestWith(['/sq/pricing', 'Çmime të thjeshta'])]
    public function test_albanian_pages_are_served_in_albanian(string $path, string $heading): void
    {
        $this->get($path)
            ->assertOk()
            ->assertSee('<html lang="sq"', false)
            ->assertSee($heading)
            ->assertSee('<link rel="canonical" href="'.url($path).'">', false)
            ->assertSee('<meta property="og:locale" content="sq_AL">', false);
    }

    public function test_the_albanian_home_page_uses_the_albanian_title_and_links(): void
    {
        $this->get('/sq')
            ->assertSee('<title>Buxheti familjar dhe shpenzimet mujore, të gjitha në një vend | Accountant</title>', false)
            ->assertSee('href="'.route('sq.features').'"', false)
            ->assertSee('"inLanguage":"sq"', false);
    }

    public function test_each_page_links_to_its_translations_with_hreflang(): void
    {
        foreach (['/features', '/sq/features'] as $path) {
            $this->get($path)
                ->assertSee('<link rel="alternate" hreflang="en" href="'.route('features').'">', false)
                ->assertSee('<link rel="alternate" hreflang="sq" href="'.route('sq.features').'">', false)
                ->assertSee('<link rel="alternate" hreflang="x-default" href="'.route('features').'">', false);
        }
    }

    public function test_the_home_page_describes_the_app_and_its_publisher_with_schema(): void
    {
        $this->get('/')
            ->assertSee('"@type":"Organization"', false)
            ->assertSee('"@type":"SoftwareApplication"', false)
            ->assertSee('"applicationCategory":"FinanceApplication"', false)
            ->assertSee('"@type":"FAQPage"', false);
    }

    #[TestWith(['/register'])]
    #[TestWith(['/login'])]
    #[TestWith(['/forgot-password'])]
    public function test_account_pages_are_kept_out_of_search_results(string $path): void
    {
        $this->get($path)
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertDontSee('hreflang', false);
    }

    public function test_sitemap_lists_every_language_version_but_not_account_pages(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee('<loc>'.route('features').'</loc>', false)
            ->assertSee('<loc>'.route('sq.home').'</loc>', false)
            ->assertSee('<loc>'.route('sq.pricing').'</loc>', false)
            ->assertSee('hreflang="sq" href="'.route('sq.features').'"', false)
            ->assertDontSee(route('register'))
            ->assertDontSee('/app');
    }
}
