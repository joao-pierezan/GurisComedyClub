<?php

namespace Tests\Feature;

use App\Enums\MetodoPagamento;
use App\Enums\OrigemPagamento;
use App\Enums\StatusIngresso;
use App\Enums\StatusPagamento;
use App\Enums\TipoEspaco;
use App\Enums\TipoIngresso;
use App\Enums\TipoPerfil;
use App\Models\Espaco;
use App\Models\IngressoReserva;
use App\Models\Pagamento;
use App\Models\Plano;
use App\Models\Show;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagamentoCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_pagamentos_crud(): void
    {
        $this->get(route('pagamentos.index'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_list_and_filter_pagamentos(): void
    {
        $admin = Usuario::factory()->create(['tipo_perfil' => TipoPerfil::ADMIN->value]);
        $cliente = Usuario::factory()->espectador()->create(['nome' => 'Maria Silva']);

        Pagamento::create([
            'usuario_id' => $cliente->id,
            'origem' => OrigemPagamento::INGRESSO,
            'metodo_pagamento' => MetodoPagamento::PIX,
            'valor' => 80.00,
            'data_pagamento' => now(),
            'status' => StatusPagamento::PAGO,
            'numero_nf' => 'NF-9991',
        ]);

        Pagamento::create([
            'usuario_id' => $admin->id,
            'origem' => OrigemPagamento::MENSALIDADE,
            'metodo_pagamento' => MetodoPagamento::DINHEIRO,
            'valor' => 120.00,
            'data_pagamento' => now(),
            'status' => StatusPagamento::PENDENTE,
            'numero_nf' => 'NF-0002',
        ]);

        $this->actingAs($admin)
            ->get(route('pagamentos.index', [
                'busca' => 'Maria',
                'origem' => OrigemPagamento::INGRESSO->value,
                'status' => StatusPagamento::PAGO->value,
            ]))
            ->assertOk()
            ->assertSee('Maria Silva')
            ->assertSee('NF-9991')
            ->assertDontSee('NF-0002');
    }

    public function test_authenticated_user_can_create_edit_and_view_pagamento(): void
    {
        $admin = Usuario::factory()->create(['tipo_perfil' => TipoPerfil::ADMIN->value]);
        $cliente = Usuario::factory()->espectador()->create();
        $show = Show::factory()->create();
        $ingresso = IngressoReserva::create([
            'usuario_id' => $cliente->id,
            'show_id' => $show->id,
            'tipo_ingresso' => TipoIngresso::COMUM,
            'valor' => 50.00,
            'qr_code' => 'QR-TEST-12345',
            'status' => StatusIngresso::CONFIRMADA,
            'data_reserva' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('pagamentos.create'))
            ->assertOk()
            ->assertSee('QR-TEST-');

        $this->actingAs($admin)
            ->post(route('pagamentos.store'), [
                'usuario_id' => $cliente->id,
                'ingresso_reserva_id' => $ingresso->id,
                'plano_id' => null,
                'origem' => OrigemPagamento::INGRESSO->value,
                'metodo_pagamento' => MetodoPagamento::PIX->value,
                'valor' => 50.00,
                'data_pagamento' => '2026-11-26 10:00:00',
                'status' => StatusPagamento::PAGO->value,
                'numero_nf' => 'NF-2026-01',
                'link_nf' => 'https://guriscomedy.com/nf/1',
            ])
            ->assertRedirect(route('pagamentos.index'))
            ->assertSessionHas('success');

        $pagamento = Pagamento::where('numero_nf', 'NF-2026-01')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('pagamentos.show', $pagamento))
            ->assertOk()
            ->assertSee('NF-2026-01');

        $this->actingAs($admin)
            ->get(route('pagamentos.edit', $pagamento))
            ->assertOk();

        $this->actingAs($admin)
            ->put(route('pagamentos.update', $pagamento), [
                'usuario_id' => $cliente->id,
                'ingresso_reserva_id' => $ingresso->id,
                'plano_id' => null,
                'origem' => OrigemPagamento::INGRESSO->value,
                'metodo_pagamento' => MetodoPagamento::CARTAO_CREDITO->value,
                'valor' => 60.00,
                'data_pagamento' => '2026-11-26 11:00:00',
                'status' => StatusPagamento::PAGO->value,
                'numero_nf' => 'NF-2026-02',
                'link_nf' => 'https://guriscomedy.com/nf/2',
            ])
            ->assertRedirect(route('pagamentos.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('pagamentos', [
            'id' => $pagamento->id,
            'metodo_pagamento' => MetodoPagamento::CARTAO_CREDITO->value,
            'numero_nf' => 'NF-2026-02',
        ]);
    }

    public function test_processar_reembolso_updates_payment_and_cancels_unused_ticket_reservation(): void
    {
        $admin = Usuario::factory()->create(['tipo_perfil' => TipoPerfil::ADMIN->value]);
        $cliente = Usuario::factory()->espectador()->create();
        $show = Show::factory()->create();
        $espaco = Espaco::create([
            'descricao' => 'Mesa Teste',
            'numero' => 99,
            'tipo' => TipoEspaco::MESA,
            'capacidade' => 4,
        ]);
        $ingresso = IngressoReserva::create([
            'usuario_id' => $cliente->id,
            'show_id' => $show->id,
            'espaco_id' => $espaco->id,
            'tipo_ingresso' => TipoIngresso::COMUM,
            'valor' => 70.00,
            'qr_code' => 'QR-REEMBOLSO',
            'status' => StatusIngresso::CONFIRMADA,
            'data_reserva' => now(),
        ]);
        $pagamento = Pagamento::create([
            'usuario_id' => $cliente->id,
            'ingresso_reserva_id' => $ingresso->id,
            'origem' => OrigemPagamento::INGRESSO,
            'metodo_pagamento' => MetodoPagamento::CARTAO_CREDITO,
            'valor' => 70.00,
            'data_pagamento' => now(),
            'status' => StatusPagamento::PAGO,
        ]);

        $this->actingAs($admin)
            ->post(route('pagamentos.reembolso', $pagamento))
            ->assertRedirect()
            ->assertSessionHas('success');

        $pagamento->refresh();
        $ingresso->refresh();

        $this->assertSame(StatusPagamento::REEMBOLSADO, $pagamento->status);
        $this->assertSame(StatusIngresso::CANCELADA, $ingresso->status);
        $this->assertNull($ingresso->espaco_id);

        // Refunding a non-PAGO payment should fail gracefully
        $this->actingAs($admin)
            ->post(route('pagamentos.reembolso', $pagamento))
            ->assertRedirect()
            ->assertSessionHas('error');
    }

    public function test_gerar_relatorio_vendas_calculates_totals_for_period(): void
    {
        $admin = Usuario::factory()->create(['tipo_perfil' => TipoPerfil::ADMIN->value]);
        $plano = Plano::create([
            'nome' => 'VIP',
            'descricao' => 'Benefícios VIP',
            'valor_mensal' => 90.00,
            'permite_camarote' => false,
        ]);
        $socio = Usuario::factory()->socio($plano)->create();

        Pagamento::create([
            'usuario_id' => $socio->id,
            'plano_id' => $plano->id,
            'origem' => OrigemPagamento::MENSALIDADE,
            'metodo_pagamento' => MetodoPagamento::PIX,
            'valor' => 90.00,
            'data_pagamento' => '2026-11-10 14:00:00',
            'status' => StatusPagamento::PAGO,
        ]);

        Pagamento::create([
            'usuario_id' => $socio->id,
            'origem' => OrigemPagamento::INGRESSO,
            'metodo_pagamento' => MetodoPagamento::DINHEIRO,
            'valor' => 40.00,
            'data_pagamento' => '2026-11-15 20:00:00',
            'status' => StatusPagamento::REEMBOLSADO,
        ]);

        // Outside period
        Pagamento::create([
            'usuario_id' => $socio->id,
            'origem' => OrigemPagamento::INGRESSO,
            'metodo_pagamento' => MetodoPagamento::PIX,
            'valor' => 500.00,
            'data_pagamento' => '2026-10-01 12:00:00',
            'status' => StatusPagamento::PAGO,
        ]);

        $relatorio = Pagamento::gerarRelatorioVendas('2026-11-01', '2026-11-30');

        $this->assertSame(2, $relatorio['quantidade_total']);
        $this->assertSame(1, $relatorio['quantidade_pagos']);
        $this->assertSame(90.0, $relatorio['total_arrecadado']);
        $this->assertSame(40.0, $relatorio['total_reembolsado']);

        $this->actingAs($admin)
            ->get(route('pagamentos.relatorio', [
                'data_inicio' => '2026-11-01',
                'data_fim' => '2026-11-30',
            ]))
            ->assertOk()
            ->assertSee('Relatório de Vendas')
            ->assertSee('90,00');
    }

    public function test_authenticated_user_can_delete_pagamento(): void
    {
        $admin = Usuario::factory()->create(['tipo_perfil' => TipoPerfil::ADMIN->value]);
        $pagamento = Pagamento::create([
            'usuario_id' => $admin->id,
            'origem' => OrigemPagamento::INGRESSO,
            'metodo_pagamento' => MetodoPagamento::DINHEIRO,
            'valor' => 45.00,
            'data_pagamento' => now(),
            'status' => StatusPagamento::PENDENTE,
        ]);

        $this->actingAs($admin)
            ->delete(route('pagamentos.destroy', $pagamento))
            ->assertRedirect(route('pagamentos.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('pagamentos', ['id' => $pagamento->id]);
    }
}
