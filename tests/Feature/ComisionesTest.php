<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComisionesTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_umbral_inclusivo_y_un_solo_dia(): void
    {
        $this->get('/comisiones?inicio=2026-11-05&fin=2026-11-05')
            ->assertOk()->assertSee('$25.00')->assertDontSee('$31.00');
    }

    public function test_suma_por_venta_y_no_por_acumulado(): void
    {
        $this->get('/comisiones?inicio=2026-11-01&fin=2026-11-12')
            ->assertOk()->assertSee('$127.00')->assertSee('$96.00');
    }

    public function test_limite_superior(): void
    {
        $this->get('/comisiones?inicio=2026-11-30&fin=2026-11-30')
            ->assertOk()->assertSee('$80.00');
    }

    public function test_sin_ventas(): void
    {
        $this->get('/comisiones?inicio=2026-12-01&fin=2026-12-02')
            ->assertOk()->assertSee('Sin ventas')->assertSee('$0.00');
    }

    public function test_rechaza_rango_invertido(): void
    {
        $this->from('/')->get('/comisiones?inicio=2026-11-30&fin=2026-11-01')
            ->assertRedirect('/')->assertSessionHasErrors('fin');
    }
}
