<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiciosLineasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_servicios_lists_bogota_landing_card(): void
    {
        $response = $this->get('/servicios');

        $response->assertOk();
        $response->assertSee(url('/desarrollo-de-software-bogota'));
        $response->assertSee('Software a la medida en Bogotá', false);
    }

    public function test_servicios_still_lists_service_landings(): void
    {
        $response = $this->get('/servicios');

        $response->assertOk();
        $response->assertSee(url('/software-a-la-medida'));
        $response->assertSee(url('/desarrollo-ecommerce'));
    }
}
