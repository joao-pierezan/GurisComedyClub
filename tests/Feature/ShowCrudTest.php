<?php

namespace Tests\Feature;

use App\Enums\StatusShow;
use App\Enums\TipoPerfil;
use App\Models\Apresentacao;
use App\Models\Show;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShowCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_shows_crud(): void
    {
        $this->get(route('shows.index'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_list_and_filter_shows(): void
    {
        $admin = Usuario::factory()->create(['tipo_perfil' => TipoPerfil::ADMIN->value]);
        $comediante = Usuario::factory()->create([
            'nome' => 'Afonso Padilha',
            'tipo_perfil' => TipoPerfil::COMEDIANTE->value,
        ]);

        $showAgendado = Show::factory()->create([
            'titulo' => 'Noite Especial de Stand Up',
            'tipo' => 'Stand Up Solo',
            'status' => StatusShow::AGENDADO,
        ]);
        Apresentacao::create([
            'show_id' => $showAgendado->id,
            'comediante_id' => $comediante->id,
            'titulo' => 'Set Principal',
            'descricao' => 'Material novo.',
            'duracao_minutos' => 60,
        ]);

        Show::factory()->create([
            'titulo' => 'Show Antigo',
            'status' => StatusShow::ENCERRADO,
        ]);

        $this->actingAs($admin)
            ->get(route('shows.index', ['busca' => 'Afonso', 'status' => StatusShow::AGENDADO->value]))
            ->assertOk()
            ->assertSee('Noite Especial de Stand Up')
            ->assertSee('Afonso Padilha')
            ->assertDontSee('Show Antigo');
    }

    public function test_authenticated_user_can_create_show_with_comedians(): void
    {
        $admin = Usuario::factory()->create(['tipo_perfil' => TipoPerfil::ADMIN->value]);
        $comediante = Usuario::factory()->create(['tipo_perfil' => TipoPerfil::COMEDIANTE->value]);

        $payload = [
            'titulo' => 'Quinta do Riso',
            'tipo' => 'Especial Convidados',
            'data_hora' => '2026-12-10 21:00:00',
            'limite_pessoas' => 120,
            'preco_base' => 55.00,
            'status' => StatusShow::AGENDADO->value,
            'comediantes' => [$comediante->id],
        ];

        $this->actingAs($admin)
            ->post(route('shows.store'), $payload)
            ->assertRedirect(route('shows.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('shows', [
            'titulo' => 'Quinta do Riso',
            'tipo' => 'Especial Convidados',
            'limite_pessoas' => 120,
            'status' => StatusShow::AGENDADO->value,
        ]);

        $show = Show::where('titulo', 'Quinta do Riso')->firstOrFail();

        $this->assertDatabaseHas('apresentacoes', [
            'show_id' => $show->id,
            'comediante_id' => $comediante->id,
        ]);
    }

    public function test_store_validates_required_fields_and_comedian_profile(): void
    {
        $admin = Usuario::factory()->create(['tipo_perfil' => TipoPerfil::ADMIN->value]);
        $espectador = Usuario::factory()->espectador()->create();

        $this->actingAs($admin)
            ->post(route('shows.store'), [
                'titulo' => '',
                'tipo' => '',
                'data_hora' => 'invalid',
                'limite_pessoas' => 0,
                'preco_base' => -10,
                'status' => 'INVALIDO',
                'comediantes' => [$espectador->id],
            ])
            ->assertSessionHasErrors([
                'titulo',
                'tipo',
                'data_hora',
                'limite_pessoas',
                'preco_base',
                'status',
                'comediantes.0',
            ]);
    }

    public function test_authenticated_user_can_view_and_update_show(): void
    {
        $admin = Usuario::factory()->create(['tipo_perfil' => TipoPerfil::ADMIN->value]);
        $show = Show::factory()->create(['status' => StatusShow::AGENDADO]);

        $this->actingAs($admin)
            ->get(route('shows.show', $show))
            ->assertOk()
            ->assertSee($show->titulo);

        $this->actingAs($admin)
            ->get(route('shows.edit', $show))
            ->assertOk();

        $this->actingAs($admin)
            ->put(route('shows.update', $show), [
                'titulo' => 'Título Atualizado',
                'tipo' => 'Improviso',
                'data_hora' => '2026-12-15 20:30:00',
                'limite_pessoas' => 140,
                'preco_base' => 65.50,
                'status' => StatusShow::EM_ANDAMENTO->value,
                'sincronizar_comediantes' => '1',
            ])
            ->assertRedirect(route('shows.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('shows', [
            'id' => $show->id,
            'titulo' => 'Título Atualizado',
            'limite_pessoas' => 140,
            'status' => StatusShow::EM_ANDAMENTO->value,
        ]);
    }

    public function test_editar_comediante_e_data_updates_date_and_syncs_comedians(): void
    {
        $admin = Usuario::factory()->create(['tipo_perfil' => TipoPerfil::ADMIN->value]);
        $comediante1 = Usuario::factory()->create(['tipo_perfil' => TipoPerfil::COMEDIANTE->value]);
        $comediante2 = Usuario::factory()->create(['tipo_perfil' => TipoPerfil::COMEDIANTE->value]);
        $show = Show::factory()->create(['status' => StatusShow::AGENDADO]);

        Apresentacao::create([
            'show_id' => $show->id,
            'comediante_id' => $comediante1->id,
            'titulo' => 'Número Original',
            'descricao' => 'Descrição preservada.',
            'duracao_minutos' => 45,
        ]);

        $this->actingAs($admin)
            ->patch(route('shows.editarComedianteData', $show), [
                'data_hora' => '2026-12-20 22:00:00',
                'comediantes' => [$comediante2->id],
            ])
            ->assertRedirect(route('shows.show', $show))
            ->assertSessionHas('success');

        $show->refresh();

        $this->assertSame('2026-12-20 22:00', $show->data_hora->format('Y-m-d H:i'));
        $this->assertDatabaseMissing('apresentacoes', [
            'show_id' => $show->id,
            'comediante_id' => $comediante1->id,
        ]);
        $this->assertDatabaseHas('apresentacoes', [
            'show_id' => $show->id,
            'comediante_id' => $comediante2->id,
        ]);
    }

    public function test_authenticated_user_can_delete_show(): void
    {
        $admin = Usuario::factory()->create(['tipo_perfil' => TipoPerfil::ADMIN->value]);
        $show = Show::factory()->create();

        $this->actingAs($admin)
            ->delete(route('shows.destroy', $show))
            ->assertRedirect(route('shows.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('shows', ['id' => $show->id]);
    }
}
