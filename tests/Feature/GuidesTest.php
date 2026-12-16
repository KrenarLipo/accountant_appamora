<?php

namespace Tests\Feature;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class GuidesTest extends TestCase
{
    #[TestWith(['/sq/udhezues/si-te-bej-buxhetin-familjar', 'Si të bëj buxhetin familjar: udhëzues hap pas hapi'])]
    #[TestWith(['/sq/udhezues/20-menyra-per-te-kursyer-para', '20 mënyra për të kursyer para çdo muaj'])]
    #[TestWith(['/sq/udhezues/si-te-ndjek-shpenzimet-mujore', 'Si të ndjek shpenzimet mujore pa stres'])]
    #[TestWith(['/sq/udhezues/inflacioni-si-ndikon-ne-xhepin-tend', 'Inflacioni: si ndikon në xhepin tënd dhe çfarë mund të bësh'])]
    #[TestWith(['/sq/udhezues/kredi-per-shtepi-cfare-duhet-te-dini', 'Kredi për shtëpi: çfarë duhet të dini para se të aplikoni'])]
    #[TestWith(['/sq/udhezues/kontabiliteti-baze-per-biznese-te-vogla', 'Kontabiliteti bazë për biznese të vogla'])]
    #[TestWith(['/guides/how-to-make-a-family-budget', 'How to make a family budget: a step-by-step guide'])]
    #[TestWith(['/guides/20-ways-to-save-money-every-month', '20 ways to save money every month'])]
    public function test_each_guide_shows_its_author_date_disclaimer_and_article_schema(string $path, string $heading): void
    {
        $this->get($path)
            ->assertOk()
            ->assertSee('<h1', false)
            ->assertSee($heading)
            ->assertSee('"@type":"Article"', false)
            ->assertSee('"dateModified":"2026-12-16"', false)
            ->assertSee('AppAmora')
            ->assertSee('<time datetime="2026-12-16">', false)
            ->assertSee(route('register'), false);
    }

    public function test_guides_link_to_their_calculator_and_other_guides_in_the_same_language(): void
    {
        $this->get('/guides/how-to-make-a-family-budget')
            ->assertSee(url('/calculators/net-salary'), false)
            ->assertSee(url('/guides/budget-template.xlsx'), false)
            ->assertSee(url('/guides/20-ways-to-save-money-every-month'), false);

        $this->get('/sq/udhezues/kredi-per-shtepi-cfare-duhet-te-dini')
            ->assertSee(url('/sq/kalkulator-kredie-per-shtepi'), false)
            ->assertSee(url('/sq/udhezues/si-te-bej-buxhetin-familjar'), false)
            ->assertDontSee('](page:', false)
            ->assertDontSee('](guide:', false);
    }

    public function test_translated_guides_link_to_each_other_and_albanian_only_guides_do_not_claim_an_english_version(): void
    {
        $this->get('/guides/how-to-make-a-family-budget')
            ->assertSee('hreflang="sq" href="'.url('/sq/udhezues/si-te-bej-buxhetin-familjar').'"', false)
            ->assertSee('hreflang="x-default" href="'.url('/guides/how-to-make-a-family-budget').'"', false);

        $this->get('/sq/udhezues/inflacioni-si-ndikon-ne-xhepin-tend')
            ->assertSee('<html lang="sq"', false)
            ->assertSee('hreflang="sq"', false)
            ->assertDontSee('hreflang="en"', false);
    }

    public function test_a_guide_is_not_found_in_a_language_it_is_not_written_in(): void
    {
        $this->get('/guides/si-te-ndjek-shpenzimet-mujore')->assertNotFound();
        $this->get('/guides/no-such-guide')->assertNotFound();
    }

    public function test_the_guide_hubs_list_the_guides_of_their_language(): void
    {
        $this->get('/guides')
            ->assertOk()
            ->assertSee(url('/guides/20-ways-to-save-money-every-month'), false)
            ->assertDontSee('/sq/udhezues/kontabiliteti', false);

        $this->get('/sq/udhezues')
            ->assertOk()
            ->assertSee('Udhëzues për paratë')
            ->assertSee(url('/sq/udhezues/kontabiliteti-baze-per-biznese-te-vogla'), false)
            ->assertSee('hreflang="en" href="'.url('/guides').'"', false);
    }

    public function test_the_budget_template_downloads_as_a_working_spreadsheet_in_the_page_language(): void
    {
        $this->get('/guides/budget-template.xlsx')->assertOk()->assertDownload('family-budget-template.xlsx');

        $response = $this->get('/sq/udhezues/shablloni-i-buxhetit.xlsx');

        $response->assertOk()->assertDownload('shablloni-i-buxhetit-familjar.xlsx');

        $sheet = IOFactory::load($response->baseResponse->getFile()->getPathname())->getActiveSheet();
        $this->assertSame('Buxheti', $sheet->getTitle());
        $this->assertSame('Kategoria', $sheet->getCell('A4')->getValue());

        $sheet->setCellValue('C6', 80_000);
        $sheet->setCellValue('C12', 30_000);
        $this->assertEquals(50_000, $sheet->getCell('C28')->getCalculatedValue());
    }

    public function test_the_sitemap_lists_every_guide_with_its_translations(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('<loc>'.url('/sq/udhezues/kontabiliteti-baze-per-biznese-te-vogla').'</loc>', false)
            ->assertSee('<loc>'.url('/guides/how-to-make-a-family-budget').'</loc>', false)
            ->assertSee('<loc>'.url('/sq/udhezues').'</loc>', false)
            ->assertDontSee('.xlsx', false);
    }

    /**
     * Blade once compiled the "@context" key as a directive, which broke the JSON-LD on every page.
     */
    #[TestWith(['/'])]
    #[TestWith(['/sq'])]
    #[TestWith(['/sq/llogarit-pagen-neto'])]
    #[TestWith(['/guides'])]
    #[TestWith(['/sq/udhezues/kredi-per-shtepi-cfare-duhet-te-dini'])]
    public function test_structured_data_is_valid_json_for_schema_org(string $path): void
    {
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $this->get($path)->assertOk()->getContent(), $matches);

        $this->assertNotEmpty($matches[1]);
        foreach ($matches[1] as $json) {
            $this->assertSame('https://schema.org', json_decode(trim($json), true, flags: JSON_THROW_ON_ERROR)['@context']);
        }
    }
}
