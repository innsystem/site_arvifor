<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_the_admin_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.usuarios.index'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.settings.edit'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_the_login_screen_is_available_to_guests(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Painel administrativo', false)
            ->assertSee('Entrar', false);
    }

    public function test_an_authenticated_admin_leaves_the_login_screen(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.login'))
            ->assertRedirect('/admin');
    }

    public function test_the_seeded_developer_is_the_first_user(): void
    {
        $this->seed();

        $developer = User::query()->find(User::PROTECTED_ID);

        $this->assertNotNull($developer);
        $this->assertSame('developer', $developer->name);
        $this->assertSame('contato@innsystem.com.br', $developer->email);
        $this->assertTrue(Hash::check('123456', $developer->password));
    }

    public function test_the_developer_can_enter_the_dashboard(): void
    {
        $this->seed();

        $this->post(route('admin.login.store'), [
            'email' => 'contato@innsystem.com.br',
            'password' => '123456',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Olá, developer', false)
            ->assertSee('Usuários', false)
            ->assertSee('Configurações', false);
    }

    public function test_invalid_credentials_stay_on_the_login(): void
    {
        $this->seed();

        $this->post(route('admin.login.store'), [
            'email' => 'contato@innsystem.com.br',
            'password' => 'errada',
        ])->assertSessionHasErrors([
            'email' => 'E-mail ou senha inválidos.',
        ]);

        $this->assertGuest();
    }

    public function test_login_is_limited_after_repeated_failures(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('admin.login.store'), [
                'email' => 'contato@innsystem.com.br',
                'password' => 'errada',
            ])->assertSessionHasErrors([
                'email' => 'E-mail ou senha inválidos.',
            ]);
        }

        $response = $this->post(route('admin.login.store'), [
            'email' => 'contato@innsystem.com.br',
            'password' => 'errada',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Muitas tentativas', session('errors')->get('email')[0]);
    }

    public function test_an_admin_can_log_out(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }
}
