<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

/**
 * Consolida el clúster "cuánto cuesta" sobre su HUB real.
 *
 * Verificado en Search Console (dic 2026): las consultas de costo
 * ("cuánto cuesta un software a la medida / para una empresa / crear / desarrollar")
 * las posee el blog /blog/cuanto-cuesta-una-agencia-de-software-en-colombia-2026
 * (pos. 8–15), NO la landing /software-a-la-medida. El problema no es profundidad
 * de página sino (1) 0 % CTR y (2) canibalización: 3–5 páginas nuestras compiten
 * por cada consulta y se reparten las señales.
 *
 * Este seeder NO toca títulos ni la landing. Hace dos cosas:
 *   1. HUB: añade un bloque que responde las variantes de costo con encabezados
 *      exactos (amplía la cobertura del hub para esas consultas de página 2).
 *   2. SPOKES: en los posts que canibalizan al hub inyecta un enlace con anchor
 *      de palabra clave hacia el hub, para concentrar la autoridad allí.
 *
 * Los enlaces hub -> landings comerciales ya los pone el CTA del blade
 * (partials/blog-detalle/content.blade.php), así que aquí no se duplican.
 *
 * Idempotente (marcadores HTML propios, distintos a otros seeders) y trabaja por
 * slug: los posts que no existan en la BD se saltan sin error.
 *
 *   php artisan db:seed --class=SeoCuantoCuestaHubSeeder --force
 */
class SeoCuantoCuestaHubSeeder extends Seeder
{
    private const HUB_SLUG = 'cuanto-cuesta-una-agencia-de-software-en-colombia-2026';

    private const HUB_URL = 'https://mytechsolutionsco.com/blog/cuanto-cuesta-una-agencia-de-software-en-colombia-2026';

    private const SERVICIO_URL = 'https://mytechsolutionsco.com/software-a-la-medida';

    private const BOGOTA_POST_URL = 'https://mytechsolutionsco.com/blog/desarrollo-de-software-en-bogota-cuanto-cuesta';

    private const LINK_MARKER = 'mt-cuesta-hub-link';

    private const CONTENT_MARKER = 'mt-cuesta-hub-content';

    /**
     * Posts del clúster de costo que canibalizan al hub: reciben un enlace con
     * anchor de palabra clave hacia el hub. El hub NO se incluye aquí.
     *
     * @var list<string>
     */
    private const SPOKES = [
        'desarrollo-de-software-en-bogota-cuanto-cuesta',
        'cuanto-cuesta-contratar-agencia-desarrollo-software-colombia-2026',
        'cuanto-cuesta-desarrollar-software-colombia-2026',
    ];

    public function run(): void
    {
        $this->reinforceHub();

        foreach (self::SPOKES as $slug) {
            $this->linkSpokeToHub($slug);
        }
    }

    private function reinforceHub(): void
    {
        $page = Page::where('slug', self::HUB_SLUG)->first();

        if (! $page) {
            $this->command?->warn('skip hub (no existe en esta BD): '.self::HUB_SLUG);

            return;
        }

        if (str_contains($page->content ?? '', self::CONTENT_MARKER)) {
            $this->command?->line('el hub ya tenía el bloque de variantes de costo');

            return;
        }

        $page->content = ($page->content ?? '').$this->hubBlock();
        $page->save();

        $this->command?->info('bloque de variantes de costo -> '.self::HUB_SLUG);
    }

    private function linkSpokeToHub(string $slug): void
    {
        $page = Page::where('slug', $slug)->first();

        if (! $page) {
            $this->command?->warn("skip (no existe en esta BD): {$slug}");

            return;
        }

        if (str_contains($page->content ?? '', self::LINK_MARKER)) {
            $this->command?->line("ya enlazaba al hub: {$slug}");

            return;
        }

        $page->content = ($page->content ?? '').$this->spokeBlock();
        $page->save();

        $this->command?->info("enlace al hub -> {$slug}");
    }

    /**
     * Bloque que amplía el hub con las variantes de costo de página 2.
     */
    private function hubBlock(): string
    {
        $servicio = self::SERVICIO_URL;
        $bogota = self::BOGOTA_POST_URL;

        return "\n<!-- ".self::CONTENT_MARKER." -->\n"
            .'<h2>¿Cuánto cuesta un software a la medida en Colombia? (precios por tipo de proyecto)</h2>'."\n"
            .'<p>Estas son las preguntas de precio que más nos llegan. Como referencia, un software a la medida <strong>arranca desde ~USD 1.500 (~$6.000.000 COP)</strong> para un MVP o un panel y crece por fases según los módulos, los usuarios y las integraciones; el valor final siempre depende del alcance.</p>'."\n"
            .'<h3>¿Cuánto cuesta un software a la medida?</h3>'."\n"
            .'<p>El punto de partida real es un MVP o panel desde ~USD 1.500 (~$6.000.000 COP). A partir de ahí el precio sube con cada módulo, rol e integración (facturación DIAN, pagos, WhatsApp, ERPs) y con la cantidad de usuarios. Lo cotizamos por fases: inviertes primero en lo esencial y escalas cuando el negocio lo pide. Mira el detalle en nuestra <a href="'.$servicio.'">guía de software a la medida</a>.</p>'."\n"
            .'<h3>¿Cuánto cuesta un software para una empresa en Colombia?</h3>'."\n"
            .'<p>Para una empresa el costo lo define cuántos procesos vas a digitalizar: un módulo puntual (inventario, órdenes o facturación) es más económico que una plataforma completa que conecta ventas, operación y reportes. En todos los casos el sistema se ajusta a tu operación real y el código y los datos quedan a tu nombre, sin licencias por usuario.</p>'."\n"
            .'<h3>¿Cuánto cuesta crear un software en Colombia?</h3>'."\n"
            .'<p>Crear un software desde cero se cotiza por etapas: descubrimiento y arquitectura, desarrollo con previews semanales y lanzamiento con capacitación. Empiezas con lo esencial y sumas funcionalidades sobre una base que ya es tuya, en lugar de pagar una suscripción indefinida por software enlatado.</p>'."\n"
            .'<h3>¿Cuánto cuesta desarrollar un software?</h3>'."\n"
            .'<p>Desarrollar un software a la medida cuesta menos de lo que parece cuando se hace por fases y con un alcance claro. El valor depende de la complejidad, pero te ahorras el sobrecosto de las licencias recurrentes y del trabajo manual entre sistemas que no se hablan.</p>'."\n"
            .'<p>¿Tu proyecto es en la capital? Revisa <a href="'.$bogota.'">cuánto cuesta desarrollar software en Bogotá</a>.</p>'."\n";
    }

    /**
     * Bloque que enlaza un spoke hacia el hub con anchor de palabra clave.
     */
    private function spokeBlock(): string
    {
        $hub = self::HUB_URL;

        return "\n<!-- ".self::LINK_MARKER." -->\n"
            .'<h2>¿Cuánto cuesta en total? Guía de precios</h2>'."\n"
            .'<p>Si buscas los rangos completos por tipo de proyecto, consulta nuestra guía: <a href="'.$hub.'">cuánto cuesta un software a la medida en Colombia: precios 2026</a>.</p>'."\n";
    }
}
