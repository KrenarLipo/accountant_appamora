<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * The money guides: which languages each one exists in, its URLs and its rendered text.
 */
class Guides
{
    private const WORDS_PER_MINUTE = 200;

    public function __construct(private LocalizedPages $localizedPages) {}

    /**
     * Guides available in a language, in the order of config/guides.php.
     *
     * @return array<string, array{slugs: array<string, string>, calculator: string, budget_template: bool, published_on: string, updated_on: string}>
     */
    public function all(?string $locale = null): array
    {
        $locale ??= app()->getLocale();

        return collect(config('guides.guides'))
            ->filter(fn (array $guide) => isset($guide['slugs'][$locale]))
            ->all();
    }

    /**
     * The key of the guide published at this slug in the given language.
     */
    public function keyForSlug(string $slug, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return collect($this->all($locale))->search(fn (array $guide) => $guide['slugs'][$locale] === $slug) ?: null;
    }

    public function url(string $key, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $slug = config("guides.guides.{$key}.slugs.{$locale}");

        return route($locale === LocalizedPages::DEFAULT_LOCALE ? 'guide' : "{$locale}.guide", ['slug' => $slug]);
    }

    /**
     * Every language version of a guide, English first.
     *
     * @return array<string, string> locale => URL
     */
    public function alternates(string $key): array
    {
        return collect(array_keys(LocalizedPages::LOCALES))
            ->filter(fn (string $locale) => config("guides.guides.{$key}.slugs.{$locale}") !== null)
            ->mapWithKeys(fn (string $locale) => [$locale => $this->url($key, $locale)])
            ->all();
    }

    public function updatedOn(string $key): Carbon
    {
        return Carbon::parse(config("guides.guides.{$key}.updated_on"))->locale(app()->getLocale());
    }

    /**
     * The guide's text as HTML, with ids on its sections and links resolved.
     *
     * Inside the Markdown, link to other pages as (page:salary-calculator), (guide:inflation),
     * (page:register) or (page:budget-template) so URLs follow the language and never go stale.
     *
     * @return array{html: string, sections: list<array{id: string, title: string}>, minutes: int}
     */
    public function content(string $key, ?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $markdown = file_get_contents(resource_path("markdown/guides/{$locale}/{$key}.md"));

        $markdown = preg_replace_callback('/\]\((page|guide):([a-z0-9-]+)(#[a-z0-9-]+)?\)/', function (array $match) use ($locale) {
            [, $type, $target] = $match;
            $url = match (true) {
                $type === 'guide' => $this->url($target, $locale),
                in_array($target, ['register', 'login'], true) => route($target),
                $target === 'budget-template' => route($locale === LocalizedPages::DEFAULT_LOCALE ? 'budget-template' : "{$locale}.budget-template"),
                default => $this->localizedPages->url($target, $locale),
            };

            return ']('.$url.($match[3] ?? '').')';
        }, $markdown);

        $sections = [];
        $html = preg_replace_callback('/<h2>(.*?)<\/h2>/s', function (array $match) use (&$sections) {
            $title = html_entity_decode(strip_tags($match[1]), ENT_QUOTES | ENT_HTML5);
            $id = Str::slug($title);
            $sections[] = ['id' => $id, 'title' => $title];

            return '<h2 id="'.$id.'">'.$match[1].'</h2>';
        }, Str::markdown($markdown, ['html_input' => 'strip', 'allow_unsafe_links' => false]));

        return [
            'html' => $html,
            'sections' => $sections,
            'minutes' => max(1, (int) round(str_word_count(strip_tags($html), 0, 'ëçËÇ') / self::WORDS_PER_MINUTE)),
        ];
    }
}
