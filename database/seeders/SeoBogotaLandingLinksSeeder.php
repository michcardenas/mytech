<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

/**
 * Enlaces INBOUND hacia la landing comercial /desarrollo-de-software-bogota.
 *
 * La landing (ver LandingsSeeder) captura el clúster comercial "desarrollo de
 * software (a la medida)(en) bogotá", que en Search Console tenía 700+
 * impresiones/trimestre con 0 clics (página 2). Para acelerar su subida le
 * pasamos autoridad desde los posts que ya rankean: los dos posts del clúster
 * Bogotá y los posts de "cuánto cuesta" (página 1).
 *
 * Complementa a SeoBogotaRescueSeeder (que enlazaba hacia /software-a-la-medida
 * y el blog); aquí el destino es la landing geo nueva. Marcador propio, así que
 * NO choca con el bloque del otro seeder.
 *
 * Idempotente: el bloque se marca con un comentario HTML y no se duplica si el
 * seeder se corre varias veces. Trabaja por slug; los que no existan se saltan.
 *
 *   php artisan db:seed --class=SeoBogotaLandingLinksSeeder --force
 */
class SeoBogotaLandingLinksSeeder extends Seeder
{
    private const MARKER = 'mt-bogota-landing-link';

    private const LANDING = 'https://mytechsolutionsco.com/desarrollo-de-software-bogota';

    public function run(): void
    {
        // Posts del clúster Bogotá: enlace directo a la landing comercial.
        foreach (['software-a-medida-bogota', 'desarrollo-de-software-en-bogota-cuanto-cuesta'] as $slug) {
            $this->inject(
                $slug,
                '¿Listo para contratar? Desarrollo de software a la medida en Bogotá',
                'Habla con una empresa de desarrollo de software a la medida en Bogotá',
            );
        }

        // Posts de autoridad (rankean en página 1): pasan equity a la landing.
        $authority = [
            'cuanto-cuesta-una-agencia-de-software-en-colombia-2026',
            'cuanto-cuesta-desarrollar-software-colombia-2026',
            'cuanto-cuesta-contratar-agencia-desarrollo-software-colombia-2026', // puede existir solo en prod
            'facturacion-electronica-dian-integrar-software',
        ];
        foreach ($authority as $slug) {
            $this->inject(
                $slug,
                '¿Buscas desarrollo de software en Bogotá?',
                'Desarrollo de software a la medida en Bogotá',
            );
        }
    }

    /**
     * Añade al final del contenido del post un bloque con un enlace a la landing.
     * No hace nada si el post no existe o si ya tiene el bloque (marcador).
     */
    private function inject(string $slug, string $titulo, string $anchor): void
    {
        $page = Page::where('slug', $slug)->first();

        if (! $page) {
            $this->command?->warn("skip (no existe en esta BD): {$slug}");

            return;
        }

        if (str_contains($page->content ?? '', self::MARKER)) {
            $this->command?->line("ya tenía enlace a la landing Bogotá: {$slug}");

            return;
        }

        $block = "\n<!-- ".self::MARKER." -->\n"
            .'<h2>'.e($titulo)."</h2>\n"
            .'<p><a href="'.self::LANDING.'">'.e($anchor)."</a></p>\n";

        $page->content = ($page->content ?? '').$block;
        $page->save();

        $this->command?->info("enlace a landing Bogotá -> {$slug}");
    }
}
