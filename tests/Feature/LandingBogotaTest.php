<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Seo;
use Database\Seeders\LandingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingBogotaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_bogota_landing_is_seeded_as_indexable_landing(): void
    {
        $this->seed(LandingsSeeder::class);

        $page = Page::where('slug', 'desarrollo-de-software-bogota')->first();

        $this->assertNotNull($page, 'La landing de Bogotá no fue sembrada.');
        $this->assertSame('landing', $page->type);
        $this->assertTrue((bool) $page->is_active);

        $seo = Seo::where('page_id', $page->id)->first();

        $this->assertNotNull($seo, 'Falta el registro SEO de la landing de Bogotá.');
        $this->assertSame('index,follow', $seo->robots);
        $this->assertSame('https://mytechsolutionsco.com/desarrollo-de-software-bogota', $seo->canonical_url);
        $this->assertTrue((bool) $seo->sitemap_include);
        $this->assertSame('desarrollo de software bogota', $seo->focus_keyword);
    }

    public function test_bogota_landing_renders_with_seo_and_h1(): void
    {
        $this->seed(LandingsSeeder::class);

        $response = $this->get('/desarrollo-de-software-bogota');

        $response->assertOk();
        $response->assertSee('Desarrollo de Software a la Medida en Bogotá | MY Tech', false);
        $response->assertSee('Desarrollo de software a la medida en', false);
        $response->assertSee('index,follow', false);
        $response->assertSee('"@type": "Service"', false);
    }
}
