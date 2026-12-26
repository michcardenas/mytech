<?php

namespace Tests\Feature;

use App\Models\Page;
use Database\Seeders\SeoBogotaLandingLinksSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoBogotaLandingLinksSeederTest extends TestCase
{
    use RefreshDatabase;

    private const LANDING = 'https://mytechsolutionsco.com/desarrollo-de-software-bogota';

    private const MARKER = 'mt-bogota-landing-link';

    public function test_injects_inbound_link_into_target_posts(): void
    {
        $bogotaPost = Page::create([
            'slug' => 'software-a-medida-bogota',
            'type' => 'blog',
            'title' => 'Software a medida en Bogotá',
            'content' => '<p>Contenido original del post.</p>',
            'is_active' => true,
        ]);

        $authorityPost = Page::create([
            'slug' => 'cuanto-cuesta-una-agencia-de-software-en-colombia-2026',
            'type' => 'blog',
            'title' => 'Cuánto cuesta una agencia de software en Colombia',
            'content' => '<p>Contenido original.</p>',
            'is_active' => true,
        ]);

        $this->seed(SeoBogotaLandingLinksSeeder::class);

        $this->assertStringContainsString(self::LANDING, $bogotaPost->fresh()->content);
        $this->assertStringContainsString(self::LANDING, $authorityPost->fresh()->content);
        $this->assertStringContainsString('Contenido original del post.', $bogotaPost->fresh()->content);
    }

    public function test_is_idempotent(): void
    {
        $post = Page::create([
            'slug' => 'desarrollo-de-software-en-bogota-cuanto-cuesta',
            'type' => 'blog',
            'title' => 'Desarrollo de software en Bogotá: cuánto cuesta',
            'content' => '<p>Original.</p>',
            'is_active' => true,
        ]);

        $this->seed(SeoBogotaLandingLinksSeeder::class);
        $this->seed(SeoBogotaLandingLinksSeeder::class);

        $this->assertSame(1, substr_count($post->fresh()->content, self::MARKER));
    }

    public function test_does_not_touch_unrelated_posts(): void
    {
        $other = Page::create([
            'slug' => 'un-post-cualquiera',
            'type' => 'blog',
            'title' => 'Un post cualquiera',
            'content' => '<p>No debe cambiar.</p>',
            'is_active' => true,
        ]);

        $this->seed(SeoBogotaLandingLinksSeeder::class);

        $this->assertSame('<p>No debe cambiar.</p>', $other->fresh()->content);
    }
}
