<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Seo;
use Database\Seeders\SeoCtrBoostSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoCtrBoostSeederTest extends TestCase
{
    use RefreshDatabase;

    private const SAAS_SLUG = 'como-crear-un-software-saas-a-medida-para-tu-nicho';

    private const NEW_TITLE = 'SaaS a la Medida para Pequeñas Empresas: Guía 2026';

    public function test_rewrites_saas_blog_title_and_meta_for_ctr(): void
    {
        $page = Page::create([
            'slug' => self::SAAS_SLUG,
            'type' => 'blog',
            'title' => 'SaaS a medida',
            'content' => '<p>Guía.</p>',
            'is_active' => true,
        ]);

        Seo::create([
            'page_id' => $page->id,
            'meta_title' => 'Cómo Crear un SaaS a Medida para tu Nicho (Guía 2026)',
            'meta_description' => 'Texto viejo que será reemplazado.',
        ]);

        $this->seed(SeoCtrBoostSeeder::class);

        $seo = $page->fresh()->seo;

        $this->assertSame(self::NEW_TITLE, $seo->meta_title);
        $this->assertStringContainsString('pequeña empresa o nicho', $seo->meta_description);
        $this->assertStringContainsString('desarrollo de un SaaS a la medida', $seo->meta_description);

        // Longitudes aptas para SERP (no truncadas por Google).
        $this->assertLessThanOrEqual(60, mb_strlen($seo->meta_title));
        $this->assertLessThanOrEqual(160, mb_strlen($seo->meta_description));

        // og/twitter se sincronizan cuando estaban vacíos.
        $this->assertSame(self::NEW_TITLE, $seo->og_title);
        $this->assertSame(self::NEW_TITLE, $seo->twitter_title);
    }

    public function test_skips_pages_without_a_seo_row(): void
    {
        $page = Page::create([
            'slug' => self::SAAS_SLUG,
            'type' => 'blog',
            'title' => 'SaaS a medida',
            'content' => '<p>Guía.</p>',
            'is_active' => true,
        ]);

        $this->seed(SeoCtrBoostSeeder::class);

        $this->assertNull($page->fresh()->seo);
    }
}
