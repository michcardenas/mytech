<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

/**
 * Paso 1 del estudio SEO (dic 2026): rescatar las páginas "Bogotá" enterradas.
 *
 * Las búsquedas comerciales de más volumen ("desarrollo de software bogotá",
 * "software a medida bogotá") aparecen en Google en posición 26–51 → 0 clics.
 * Las páginas ya existen; lo que les falta es enlazado interno que les pase
 * autoridad y acorta el meta-title del post principal para que no se trunque
 * en la SERP.
 *
 * Idempotente: el bloque de enlaces se marca con un comentario HTML y no se
 * duplica si el seeder se corre varias veces. Trabaja por slug, así que es
 * seguro correrlo en cualquier base (los slugs que no existan se saltan).
 *
 *   php artisan db:seed --class=SeoBogotaRescueSeeder --force
 */
class SeoBogotaRescueSeeder extends Seeder
{
    private const MARKER = 'mt-bogota-internal-links';
    private const BASE   = 'https://mytechsolutionsco.com';

    public function run(): void
    {
        // 1) Acortar el meta-title del post Bogotá principal (74 → 52 car.)
        $post = Page::where('slug', 'desarrollo-de-software-en-bogota-cuanto-cuesta')->with('seo')->first();
        if ($post && $post->seo) {
            $post->seo->meta_title = 'Desarrollo de Software en Bogotá: Precios Reales 2026';
            $post->seo->save();
            $this->command->info('meta_title #' . $post->id . ' -> ' . strlen($post->seo->meta_title) . ' car.');
        }

        // 2) Clúster Bogotá: los dos posts se enlazan entre sí + landing + contacto
        $this->inject('software-a-medida-bogota', 'Sigue leyendo sobre desarrollo de software en Bogotá', [
            [self::BASE . '/blog/desarrollo-de-software-en-bogota-cuanto-cuesta', 'Desarrollo de software en Bogotá: cuánto cuesta y cómo elegir la empresa correcta'],
            [self::BASE . '/software-a-la-medida', 'Desarrollo de software a la medida: SaaS, ERP y CRM para empresas'],
            [self::BASE . '/contacto', 'Cotiza tu proyecto de software en Bogotá (respuesta en 24h)'],
        ]);
        $this->inject('desarrollo-de-software-en-bogota-cuanto-cuesta', 'Sigue leyendo sobre software a medida en Bogotá', [
            [self::BASE . '/blog/software-a-medida-bogota', 'Software a medida en Bogotá: automatiza procesos y vende más'],
            [self::BASE . '/software-a-la-medida', 'Desarrollo de software a la medida: SaaS, ERP y CRM para empresas'],
            [self::BASE . '/contacto', 'Cotiza tu proyecto de software en Bogotá (respuesta en 24h)'],
        ]);

        // 3) Posts de autoridad (rankean en página 1) -> pasan equity a las páginas Bogotá
        $authority = [
            'cuanto-cuesta-una-agencia-de-software-en-colombia-2026',
            'cuanto-cuesta-desarrollar-software-colombia-2026',
            'cuanto-cuesta-contratar-agencia-desarrollo-software-colombia-2026', // puede existir solo en prod
            'facturacion-electronica-dian-integrar-software',
        ];
        foreach ($authority as $slug) {
            $this->inject($slug, '¿Buscas desarrollo de software en Bogotá?', [
                [self::BASE . '/blog/desarrollo-de-software-en-bogota-cuanto-cuesta', 'Desarrollo de software en Bogotá: cuánto cuesta y cómo elegir'],
                [self::BASE . '/software-a-la-medida', 'Software a la medida para empresas: SaaS, ERP y CRM'],
            ]);
        }
    }

    /**
     * Añade un bloque de enlaces internos al final del contenido del post.
     * No hace nada si el post no existe o si ya tiene el bloque (marcador).
     */
    private function inject(string $slug, string $titulo, array $links): void
    {
        $page = Page::where('slug', $slug)->first();

        if (! $page) {
            $this->command->warn("skip (no existe en esta BD): {$slug}");
            return;
        }
        if (str_contains($page->content ?? '', self::MARKER)) {
            $this->command->line("ya tenía enlaces internos: {$slug}");
            return;
        }

        $items = '';
        foreach ($links as [$url, $label]) {
            $items .= '    <li><a href="' . $url . '">' . e($label) . '</a></li>' . "\n";
        }

        $block = "\n<!-- " . self::MARKER . " -->\n"
            . '<h2>' . e($titulo) . "</h2>\n"
            . "<ul>\n" . $items . "</ul>\n";

        $page->content = ($page->content ?? '') . $block;
        $page->save();

        $this->command->info("enlaces internos -> {$slug} (" . count($links) . ')');
    }
}
