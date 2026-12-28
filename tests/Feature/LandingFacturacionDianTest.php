<?php

namespace Tests\Feature;

use Database\Seeders\LandingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingFacturacionDianTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(LandingsSeeder::class);
    }

    public function test_dian_landing_targets_integration_keywords(): void
    {
        $response = $this->get('/software-facturacion-electronica-dian');

        $response->assertOk();
        // Title e intención de integración (consultas de página 2).
        $response->assertSee('Software de Facturación Electrónica DIAN e Integración ERP | MY Tech', false);
        $response->assertSee('integrado con tu ERP', false);
        $response->assertSee('Integración de la facturación electrónica con tu ERP y tu software contable', false);
        $response->assertSee('¿Pueden integrar la facturación electrónica con mi ERP o mi sistema contable?', false);
    }

    public function test_erp_landing_links_to_dian_landing(): void
    {
        $response = $this->get('/software-erp-a-la-medida');

        $response->assertOk();
        $response->assertSee(url('/software-facturacion-electronica-dian'));
    }
}
