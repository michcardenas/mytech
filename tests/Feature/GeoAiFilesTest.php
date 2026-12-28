<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Verifica los artefactos GEO (optimización para motores generativos / AI Overviews):
 * public/robots.txt y public/llms.txt. Son archivos estáticos que en producción
 * sirve Apache directamente (ver public/.htaccess: RewriteCond !-f), así que se
 * prueban leyendo el archivo, no vía HTTP (la ruta /robots.txt del controlador
 * queda inactiva mientras el archivo estático exista).
 */
class GeoAiFilesTest extends TestCase
{
    private function robots(): string
    {
        return (string) file_get_contents(public_path('robots.txt'));
    }

    private function llms(): string
    {
        return (string) file_get_contents(public_path('llms.txt'));
    }

    public function test_robots_welcomes_ai_crawlers_without_exposing_private_areas(): void
    {
        $robots = $this->robots();

        foreach (['GPTBot', 'OAI-SearchBot', 'ClaudeBot', 'anthropic-ai', 'PerplexityBot', 'Google-Extended', 'CCBot'] as $ua) {
            $this->assertStringContainsString("User-agent: {$ua}", $robots);
        }

        // El grupo de IA sigue protegiendo las áreas privadas.
        $this->assertStringContainsString('Disallow: /admin/', $robots);

        // Apunta al sitemap y al llms.txt.
        $this->assertStringContainsString('Sitemap: https://mytechsolutionsco.com/sitemap.xml', $robots);
        $this->assertStringContainsString('llms.txt', $robots);
    }

    public function test_llms_lists_dedicated_landing_pages_with_prices(): void
    {
        $llms = $this->llms();

        $landings = [
            'software-a-la-medida',
            'software-erp-a-la-medida',
            'software-crm-a-la-medida',
            'software-facturacion-electronica-dian',
            'desarrollo-de-apps-moviles',
            'integracion-de-sistemas',
            'automatizacion-ia-empresas',
            'chatbots-ia-whatsapp',
            'desarrollo-ecommerce',
            'desarrollo-de-software-bogota',
        ];
        foreach ($landings as $slug) {
            $this->assertStringContainsString("https://mytechsolutionsco.com/{$slug}", $llms);
        }

        // Ya no enruta los servicios al genérico /servicios.
        $this->assertStringNotContainsString('(https://mytechsolutionsco.com/servicios)', $llms);

        // Precios concretos para citabilidad (deben coincidir con las landings).
        $this->assertStringContainsString('USD 750', $llms);
        $this->assertStringContainsString('USD 1.500', $llms);
    }
}
