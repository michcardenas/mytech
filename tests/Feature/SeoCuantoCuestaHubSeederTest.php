<?php

namespace Tests\Feature;

use App\Models\Page;
use Database\Seeders\SeoCuantoCuestaHubSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoCuantoCuestaHubSeederTest extends TestCase
{
    use RefreshDatabase;

    private const HUB_SLUG = 'cuanto-cuesta-una-agencia-de-software-en-colombia-2026';

    private const HUB_URL = 'https://mytechsolutionsco.com/blog/cuanto-cuesta-una-agencia-de-software-en-colombia-2026';

    private const SERVICIO_URL = 'https://mytechsolutionsco.com/software-a-la-medida';

    private const LINK_MARKER = 'mt-cuesta-hub-link';

    private const CONTENT_MARKER = 'mt-cuesta-hub-content';

    private function makePage(string $slug, string $content): Page
    {
        return Page::create([
            'slug' => $slug,
            'type' => 'blog',
            'title' => $slug,
            'content' => $content,
            'is_active' => true,
        ]);
    }

    public function test_hub_gets_variant_cost_content_block(): void
    {
        $hub = $this->makePage(self::HUB_SLUG, '<p>Contenido original del hub.</p>');

        $this->seed(SeoCuantoCuestaHubSeeder::class);

        $content = $hub->fresh()->content;

        $this->assertStringContainsString('Contenido original del hub.', $content);
        $this->assertStringContainsString(self::CONTENT_MARKER, $content);

        // Cubre las consultas de página 2 con encabezados exactos.
        $this->assertStringContainsString('¿Cuánto cuesta un software a la medida?', $content);
        $this->assertStringContainsString('¿Cuánto cuesta un software para una empresa en Colombia?', $content);
        $this->assertStringContainsString('¿Cuánto cuesta crear un software en Colombia?', $content);
        $this->assertStringContainsString('¿Cuánto cuesta desarrollar un software?', $content);

        // Enlace interno a la landing de servicio (sin tocar la landing).
        $this->assertStringContainsString(self::SERVICIO_URL, $content);
    }

    public function test_spokes_link_to_hub_with_keyword_anchor(): void
    {
        $spoke = $this->makePage('cuanto-cuesta-desarrollar-software-colombia-2026', '<p>Spoke original.</p>');
        $bogota = $this->makePage('desarrollo-de-software-en-bogota-cuanto-cuesta', '<p>Bogotá original.</p>');

        $this->seed(SeoCuantoCuestaHubSeeder::class);

        foreach ([$spoke, $bogota] as $page) {
            $content = $page->fresh()->content;
            $this->assertStringContainsString(self::LINK_MARKER, $content);
            $this->assertStringContainsString(self::HUB_URL, $content);
            $this->assertStringContainsString('cuánto cuesta un software a la medida en Colombia', $content);
        }

        // Conserva el contenido original del post.
        $this->assertStringContainsString('Spoke original.', $spoke->fresh()->content);
    }

    public function test_hub_does_not_get_spoke_link_and_seeder_is_idempotent(): void
    {
        $hub = $this->makePage(self::HUB_SLUG, '<p>Hub.</p>');
        $spoke = $this->makePage('cuanto-cuesta-desarrollar-software-colombia-2026', '<p>Spoke.</p>');

        $this->seed(SeoCuantoCuestaHubSeeder::class);
        $this->seed(SeoCuantoCuestaHubSeeder::class);

        // El hub recibe el bloque de contenido, nunca el enlace de spoke.
        $this->assertStringNotContainsString(self::LINK_MARKER, $hub->fresh()->content);

        // Idempotente: cada bloque aparece una sola vez tras dos corridas.
        $this->assertSame(1, substr_count($hub->fresh()->content, self::CONTENT_MARKER));
        $this->assertSame(1, substr_count($spoke->fresh()->content, self::LINK_MARKER));
    }

    public function test_does_not_touch_unrelated_posts(): void
    {
        $other = $this->makePage('un-post-cualquiera', '<p>No debe cambiar.</p>');

        $this->seed(SeoCuantoCuestaHubSeeder::class);

        $this->assertSame('<p>No debe cambiar.</p>', $other->fresh()->content);
    }
}
