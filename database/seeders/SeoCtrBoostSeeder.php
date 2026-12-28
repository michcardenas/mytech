<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

/**
 * Paso 2 del estudio SEO (dic 2026): subir el CTR de los blogs que YA rankean
 * en página 1 (posición 6–11) pero con CTR 0,3–0,9 %.
 *
 * Causa detectada en Search Console: varios meta_title pasan de ~60 caracteres
 * (Google los trunca y se pierde el gancho) y varias meta_description pasan de
 * ~160. Aquí se reescriben a títulos cortos, con número/año y gancho, y
 * descripciones con beneficio + CTA, alineados a lo que la gente busca.
 *
 * Trabaja por slug (seguro en cualquier base: los que no existan se saltan) y
 * mantiene og_* / twitter_* en sincronía. Idempotente: re-correrlo deja lo mismo.
 *
 *   php artisan db:seed --class=SeoCtrBoostSeeder --force
 */
class SeoCtrBoostSeeder extends Seeder
{
    public function run(): void
    {
        $updates = [
            // slug => [meta_title (<=60), meta_description (<=155)]
            'cuanto-cuesta-una-agencia-de-software-en-colombia-2026' => [
                '¿Cuánto Cuesta una Agencia de Software en Colombia? 2026',
                'Precios reales 2026 por tipo de proyecto, qué incluye cada nivel y cuándo conviene agencia vs. freelancer. Guía con rangos claros para no pagar de más.',
            ],
            'cuanto-cuesta-contratar-agencia-desarrollo-software-colombia-2026' => [
                'Cuánto Cuesta Contratar una Agencia de Software 2026',
                'Qué contratas exactamente y cuánto cuesta en Colombia 2026: los 3 niveles de proyecto, precios reales y cómo pedir una cotización honesta en 48 horas.',
            ],
            'cuanto-cuesta-desarrollar-software-colombia-2026' => [
                '¿Cuánto Cuesta Desarrollar Software en Colombia? 2026',
                'Rangos de precio reales 2026 para desarrollar software a medida en Colombia por tipo de proyecto. Freelancer vs. agencia y qué incluye cada opción.',
            ],
            'facturacion-electronica-dian-integrar-software' => [
                'Integrar Facturación Electrónica DIAN a tu Software 2026',
                'Conecta la facturación electrónica DIAN a tu ERP, CRM o e-commerce y automatiza emisión, validación y PDF. Opciones, costos y un plan por fases.',
            ],
            // 28-dic-2026 (P2, Cubo C): esta página rankea pág.1 con 0 clics para
            // "saas a medida para pequeñas empresas" (pos 4,5) y "desarrollo de saas
            // a medida" (pos 8,3). Title antes = "Cómo Crear un SaaS... para tu Nicho";
            // ahora lidera con las consultas comerciales reales para subir el CTR.
            'como-crear-un-software-saas-a-medida-para-tu-nicho' => [
                'SaaS a la Medida para Pequeñas Empresas: Guía 2026',
                'Qué es y cómo funciona el desarrollo de un SaaS a la medida para una pequeña empresa o nicho, con costos reales. Guía 2026 con pasos y ejemplos.',
            ],
            'cuanto-cuesta-chatbot-ia-whatsapp' => [
                '¿Cuánto Cuesta un Chatbot con IA para WhatsApp? 2026',
                'Precios reales 2026 de un chatbot con IA para WhatsApp: cobro por mensaje vs. mensual, qué incluye y cuándo se paga solo. Guía para decidir sin sorpresas.',
            ],
            'cuanto-cuesta-tienda-online-a-la-medida' => [
                '¿Cuánto Cuesta una Tienda Online a la Medida? 2026',
                'Precios reales 2026 de un e-commerce a la medida en Colombia vs. Shopify: qué incluye, pasarelas locales (Wompi, Nequi) y cuándo conviene cada opción.',
            ],
        ];

        foreach ($updates as $slug => [$title, $desc]) {
            $page = Page::where('slug', $slug)->with('seo')->first();

            if (! $page) {
                $this->command->warn("skip (no existe en esta BD): {$slug}");

                continue;
            }
            if (! $page->seo) {
                $this->command->warn("skip (sin registro seo): {$slug}");

                continue;
            }

            $seo = $page->seo;
            $seo->meta_title = $title;
            $seo->meta_description = $desc;

            // Mantener og_* / twitter_* en sincronía (mismo criterio que SeoOptimizeMetadataSeeder)
            foreach (['og_title', 'twitter_title'] as $f) {
                if (empty($seo->{$f}) || strlen($seo->{$f}) > 60) {
                    $seo->{$f} = $title;
                }
            }
            foreach (['og_description', 'twitter_description'] as $f) {
                if (empty($seo->{$f}) || strlen($seo->{$f}) > 160) {
                    $seo->{$f} = $desc;
                }
            }

            $seo->save();
            $this->command->info("OK {$slug} -> T:".mb_strlen($title).' D:'.mb_strlen($desc));
        }
    }
}
