<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\JobOffer;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    private function listing(array $data = []): Listing
    {
        $category = Category::firstOrCreate(['slug' => 'terrains'], ['name' => 'Terrains', 'is_active' => true]);

        return Listing::create($data + [
            'user_id' => User::factory()->create()->id, 'category_id' => $category->id, 'type' => 'offer',
            'title' => 'Terrain de 2 hectares', 'product' => 'Terrain', 'description' => 'Source import: VEN-0014',
            'price' => 5000000, 'location' => 'Mboro, Sénégal', 'status' => 'active',
        ]);
    }

    private function schemas(string $html): array
    {
        preg_match_all('~<script type="application/ld\+json">(.*?)</script>~s', $html, $m);

        return array_map(function ($json) {
            $data = json_decode(trim($json), true);
            $this->assertSame('https://schema.org', $data['@context'] ?? null);

            return $data;
        }, $m[1]);
    }

    private function find(array $schemas, string $type): ?array
    {
        return collect($schemas)->flatMap(fn ($s) => $s['@graph'] ?? [$s])->firstWhere('@type', $type);
    }

    public function test_category_has_its_own_title_h1_and_canonical(): void
    {
        $this->listing();
        $this->get('/produits?category=terrains')->assertOk()
            ->assertSee('<title>Terrain agricole à vendre au Sénégal : champs et vergers | Agrikoom</title>', false)
            ->assertSee('Terrains agricoles à vendre au Sénégal</h1>', false)
            ->assertSee('<link rel="canonical" href="'.route('products.index', ['category' => 'terrains']).'">', false)
            ->assertSee('content="index, follow, max-image-preview:large"', false);
    }

    public function test_filters_and_empty_categories_are_not_indexed(): void
    {
        $this->listing();
        Category::create(['name' => 'Tubercules', 'slug' => 'tubercules', 'is_active' => true]);
        foreach (['/produits?search=riz', '/produits?category=tubercules', '/produits?category=inconnue', '/login'] as $url) {
            $this->get($url)->assertOk()->assertSee('content="noindex, follow"', false);
        }
        $this->get('/sitemap.xml')->assertOk()->assertSee('category=terrains')->assertDontSee('category=tubercules');
    }

    public function test_listing_has_valid_product_schema_and_clean_description(): void
    {
        $listing = $this->listing(['title' => 'Terrain </script><b>x']);
        $html = $this->get(route('listings.show', $listing))->assertOk()->getContent();
        $product = $this->find($this->schemas($html), 'Product');
        $this->assertSame('5000000', $product['offers']['price']);
        $this->assertSame('XOF', $product['offers']['priceCurrency']);
        $this->assertStringNotContainsString('VEN-0014', $product['description']);
        $this->assertNotNull($this->find($this->schemas($html), 'BreadcrumbList'));

        $free = $this->listing(['price' => null]);
        $this->assertNull($this->find($this->schemas($this->get(route('listings.show', $free))->getContent()), 'Product'));
    }

    public function test_job_schema_only_for_open_offers(): void
    {
        $data = ['title' => 'Magasinier', 'slug' => 'magasinier', 'company' => 'Test SARL', 'location' => 'Dakar', 'contract_type' => 'CDD',
            'summary' => 'Gestion du stock', 'apply_email' => 'rh@example.com', 'status' => 'active', 'deadline' => now()->addWeek()];
        $job = JobOffer::create($data);
        $schema = $this->find($this->schemas($this->get(route('jobs.show', $job))->assertOk()->getContent()), 'JobPosting');
        $this->assertSame('TEMPORARY', $schema['employmentType']);
        $this->assertSame('SN', $schema['jobLocation']['address']['addressCountry']);

        $job->update(['deadline' => now()->subDay()]);
        $this->assertNull($this->find($this->schemas($this->get(route('jobs.show', $job))->getContent()), 'JobPosting'));
    }

    public function test_job_schema_has_regions_and_only_written_salaries(): void
    {
        $job = JobOffer::create(['title' => 'Comptable', 'slug' => 'comptable', 'company' => 'Test SARL', 'location' => 'Thiaroye-sur-Mer, Dakar',
            'contract_type' => 'CDD', 'summary' => 'Salaire : 250 000 FCFA par mois.', 'apply_email' => 'rh@example.com', 'status' => 'active']);
        $schema = fn () => $this->find($this->schemas($this->get(route('jobs.show', $job))->assertOk()->getContent()), 'JobPosting');

        $this->assertSame(['Thiaroye-sur-Mer', 'Dakar'], [$schema()['jobLocation']['address']['addressLocality'], $schema()['jobLocation']['address']['addressRegion']]);
        $this->assertSame(['@type' => 'QuantitativeValue', 'unitText' => 'MONTH', 'value' => 250000], $schema()['baseSalary']['value']);

        $job->update(['location' => 'Kaffrine, Fatick et Diourbel, Sénégal', 'summary' => 'Rémunération : 700 000 à 900 000 FCFA brut par mois, selon profil.']);
        $this->assertSame(['Kaffrine', 'Fatick', 'Diourbel'], array_column(array_column($schema()['jobLocation'], 'address'), 'addressRegion'));
        $this->assertSame([700000, 900000], [$schema()['baseSalary']['value']['minValue'], $schema()['baseSalary']['value']['maxValue']]);

        $job->update(['location' => 'Village inconnu', 'summary' => 'Rémunération fixe et prime. Budget : 500 000 FCFA.']);
        $this->assertArrayNotHasKey('addressRegion', $schema()['jobLocation']['address']);
        $this->assertArrayNotHasKey('baseSalary', $schema());
    }

    public function test_job_list_pages_are_indexable_and_filters_are_not(): void
    {
        foreach (range(1, 13) as $i) {
            JobOffer::create(['title' => 'Poste '.$i, 'slug' => 'poste-'.$i, 'summary' => 'Mission', 'status' => 'active']);
        }
        $tag = fn (array $q) => '<link rel="canonical" href="'.route('jobs.index', $q).'">';
        $this->get('/emplois')->assertOk()->assertSee($tag([]), false)->assertSee('content="index, follow', false);
        $this->get('/emplois?page=2')->assertOk()->assertSee($tag(['page' => 2]), false)->assertSee('content="index, follow', false)->assertSee('(page 2)');
        $this->get('/blog?page=2')->assertOk()->assertSee('<link rel="canonical" href="'.route('blog.index').'?page=2">', false);
        foreach (['search=poste', 'location=Dakar', 'page=9'] as $query) {
            $this->get('/emplois?'.$query)->assertOk()->assertSee('content="noindex, follow"', false);
        }
    }

    public function test_job_contract_types_are_translated_for_google(): void
    {
        $job = JobOffer::create(['title' => 'Agent', 'slug' => 'agent', 'company' => 'Test SARL', 'location' => 'Dakar',
            'summary' => 'Mission', 'apply_email' => 'rh@example.com', 'status' => 'active']);
        $cases = ['Freelance' => 'CONTRACTOR', 'Contrat de services, 1 an' => 'CONTRACTOR', 'Collaboration indépendante' => 'CONTRACTOR',
            'Consultance de 3 mois' => 'CONTRACTOR', 'CDD de 6 mois' => 'TEMPORARY', 'Stage de 3 à 11 mois' => 'INTERN', 'CDI' => 'FULL_TIME',
            'Contrat à durée indéterminée' => 'FULL_TIME', 'CDD ou CDI' => ['FULL_TIME', 'TEMPORARY'], 'Commercial terrain' => null, '' => null];
        foreach ($cases as $contract => $expected) {
            $job->update(['contract_type' => $contract]);
            $schema = $this->find($this->schemas($this->get(route('jobs.show', $job))->getContent()), 'JobPosting');
            $this->assertSame($expected, $schema['employmentType'] ?? null, $contract);
        }
    }

    public function test_photo_credit_is_not_sent_as_description(): void
    {
        $listing = $this->listing(['title' => 'Gants', 'description' => "Disponible en gros.\nPhoto d'illustration : M. Majer, CC BY-SA 3.0, via Wikimedia Commons."]);
        $text = \App\Support\Seo::listingDescription($listing);
        $this->assertStringNotContainsString('Wikimedia', $text);
        $this->assertStringContainsString('Disponible en gros.', $text);
    }

    public function test_llms_txt_lists_public_pages_only(): void
    {
        $this->listing();
        Category::create(['name' => 'Tubercules', 'slug' => 'tubercules', 'is_active' => true]);
        $article = ['excerpt' => 'Résumé', 'content' => 'Texte', 'category' => 'Conseils'];
        \App\Models\Article::create($article + ['title' => 'Cultiver le piment', 'slug' => 'piment', 'status' => 'published']);
        \App\Models\Article::create($article + ['title' => 'Brouillon secret', 'slug' => 'brouillon', 'status' => 'draft']);
        $response = $this->get('/llms.txt')->assertOk()->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $this->assertStringStartsWith("# Agrikoom\n\n> ", $response->getContent());
        foreach (['category=terrains', '[Cultiver le piment]('.route('blog.show', 'piment').') : Résumé', route('jobs.index'), route('sitemap')] as $text) {
            $this->assertStringContainsString($text, $response->getContent());
        }
        foreach (['Brouillon secret', 'category=tubercules', '/admin', '/login'] as $text) {
            $this->assertStringNotContainsString($text, $response->getContent());
        }
    }

    public function test_a_view_does_not_change_the_sitemap_date(): void
    {
        $listing = $this->listing();
        $before = $listing->fresh()->updated_at;
        $this->travel(2)->hours();
        $this->get(route('listings.show', $listing), ['User-Agent' => 'Mozilla/5.0 Mobile'])->assertOk();
        $this->assertSame(1, (int) $listing->fresh()->views_count);
        $this->assertTrue($before->equalTo($listing->fresh()->updated_at));
    }

    public function test_about_page_is_public_and_linked(): void
    {
        $html = $this->get('/qui-sommes-nous')->assertOk()->assertSee('Agrikoom, la marketplace agricole du Sénégal')->assertSee(config('agrikoom_app.email'))->getContent();
        $this->assertSame(url('/').'#organisation', $this->find($this->schemas($html), 'AboutPage')['mainEntity']['@id']);
        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertSame(array_values(config('seo.social')), $this->find($this->schemas($html), 'Organization')['sameAs']);
        $this->assertStringContainsString('href="https://www.instagram.com/agrikoomsn/"', $html);
        $this->get('/')->assertOk()->assertSee('Agrikoom, la marketplace agricole du Sénégal')->assertSee(route('about'));
        $this->get('/sitemap.xml')->assertOk()->assertSee(route('about'));
    }

    public function test_home_schema_is_valid(): void
    {
        $this->assertNotNull($this->find($this->schemas($this->get('/')->assertOk()->getContent()), 'Organization'));
    }

    public function test_listing_title_does_not_repeat_price_or_town(): void
    {
        $listing = $this->listing(['title' => 'Gombo frais à Thiès, 300 FCFA le kg', 'price' => 300, 'location' => 'Thies, Sénégal']);
        $this->get(route('listings.show', $listing))->assertSee('<title>Gombo frais à Thiès, 300 FCFA le kg | Agrikoom</title>', false);
    }

    public function test_every_listing_and_job_is_linked_from_another_page(): void
    {
        $other = Category::create(['name' => 'Fruits', 'slug' => 'fruits', 'is_active' => true]);
        $listings = collect(range(1, 12))->map(fn ($i) => $this->listing(['title' => 'Annonce '.$i] + ($i === 5 ? ['category_id' => $other->id] : [])));
        $expired = $this->listing(['title' => 'Annonce expirée', 'expires_at' => now()->subDay()]);
        $html = $listings->mapWithKeys(fn ($l) => [$l->id => $this->get(route('listings.show', $l))->assertOk()->getContent()]);
        foreach ($listings as $l) {
            $this->assertTrue($html->except($l->id)->contains(fn ($h) => str_contains($h, 'href="'.route('listings.show', $l).'"')), $l->title);
        }
        $this->assertFalse($html->contains(fn ($h) => str_contains($h, 'Annonce expirée')));

        $jobs = collect(range(1, 9))->map(fn ($i) => JobOffer::create(['title' => 'Poste '.$i, 'slug' => 'poste-'.$i, 'status' => 'active', 'location' => $i === 4 ? 'Matam' : 'Dakar', 'summary' => 'x', 'description' => 'x', 'company' => 'ACME']));
        $html = $jobs->mapWithKeys(fn ($j) => [$j->id => $this->get(route('jobs.show', $j))->assertOk()->getContent()]);
        foreach ($jobs as $j) {
            $this->assertTrue($html->except($j->id)->contains(fn ($h) => str_contains($h, 'href="'.route('jobs.show', $j).'"')), $j->title);
        }
    }

    public function test_no_search_placeholder_url_is_given_to_google(): void
    {
        $this->get('/')->assertOk()->assertDontSee('search_term_string', false);
    }

    public function test_prices_page_is_public_dated_and_in_the_sitemap(): void
    {
        $this->get('/prix-agricoles-senegal')->assertOk()->assertSee('noindex, follow', false);
        $this->get('/sitemap.xml')->assertDontSee('prix-agricoles-senegal');
        \Illuminate\Support\Facades\Cache::flush();

        $this->travelTo('2026-12-24 10:00:00');
        \App\Models\MarketPrice::create(['product_name' => 'Oignon', 'price_range' => '10 000 – 15 000 FCFA', 'unit' => 'Sac de 25 kg', 'is_active' => true]);
        $html = $this->get('/prix-agricoles-senegal')->assertOk()->assertDontSee('noindex', false)
            ->assertSee('Oignon : 10 000 – 15 000 FCFA (sac de 25 kg), selon les annonces publiées sur Agrikoom, au 24 décembre 2026.')->getContent();
        $data = $this->find($this->schemas($html), 'Dataset');
        $this->assertSame('10 000 – 15 000 FCFA', $data['variableMeasured'][0]['value']);
        $this->assertStringStartsWith('2026-12-24', $data['dateModified']);
        $this->get('/sitemap.xml')->assertSee(route('prices.index'));
        $this->get('/')->assertSee(route('prices.index'));
    }

    public function test_faq_schema_matches_the_visible_text(): void
    {
        $html = $this->get('/qui-sommes-nous')->assertOk()->getContent();
        $faq = $this->find($this->schemas($html), 'FAQPage')['mainEntity'];
        $this->assertCount(count(\App\Support\Geo::faq()), $faq);
        foreach ($faq as $q) {
            $this->assertStringContainsString(e($q['name']).'</h3>', $html);
            $this->assertStringContainsString(e($q['acceptedAnswer']['text']).'</p>', $html);
        }
    }

    public function test_category_date_in_the_sitemap_follows_its_last_listing(): void
    {
        $this->travelTo('2026-12-01 08:00:00');
        $this->listing();
        $this->travelTo('2026-12-20 08:00:00');
        $this->listing();
        $xml = simplexml_load_string($this->get('/sitemap.xml')->assertOk()->getContent());
        $category = collect(iterator_to_array($xml->url, false))->first(fn ($u) => str_contains((string) $u->loc, 'category=terrains'));
        $this->assertStringStartsWith('2026-12-20', (string) $category->lastmod);
    }
}
