<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUsersTest extends TestCase
{
    use RefreshDatabase;

    private User $developer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->developer = new User;
        $this->developer->id = User::PROTECTED_ID;
        $this->developer->forceFill([
            'name' => 'developer',
            'email' => 'contato@innsystem.com.br',
            'password' => '123456',
            'email_verified_at' => now(),
        ])->save();
    }

    public function test_the_policy_protects_the_developer_and_the_signed_in_user(): void
    {
        $other = User::factory()->create();
        $third = User::factory()->create();

        $this->assertTrue(Gate::forUser($this->developer)->allows('update', $this->developer));
        $this->assertTrue(Gate::forUser($this->developer)->allows('delete', $this->developer));
        $this->assertTrue(Gate::forUser($this->developer)->allows('update', $other));
        $this->assertTrue(Gate::forUser($this->developer)->allows('delete', $other));

        $this->assertFalse(Gate::forUser($other)->allows('update', $this->developer));
        $this->assertFalse(Gate::forUser($other)->allows('delete', $this->developer));
        $this->assertTrue(Gate::forUser($other)->allows('update', $other));
        $this->assertFalse(Gate::forUser($other)->allows('delete', $other));
        $this->assertTrue(Gate::forUser($other)->allows('update', $third));
        $this->assertTrue(Gate::forUser($other)->allows('delete', $third));
    }

    public function test_an_admin_can_register_another_user(): void
    {
        $this->actingAs($this->developer)
            ->post(route('admin.usuarios.store'), [
                'name' => 'Ana Souza',
                'email' => 'ana@arvifor.com.br',
                'password' => 'segredo',
                'password_confirmation' => 'segredo',
            ])
            ->assertRedirect(route('admin.usuarios.index'))
            ->assertSessionHas('success', 'Usuário cadastrado.');

        $created = User::query()->where('email', 'ana@arvifor.com.br')->first();

        $this->assertNotNull($created);
        $this->assertSame('Ana Souza', $created->name);
        $this->assertTrue(Hash::check('segredo', $created->password));
    }

    public function test_a_new_user_requires_name_email_and_password(): void
    {
        $this->actingAs($this->developer)
            ->post(route('admin.usuarios.store'), [])
            ->assertSessionHasErrors([
                'name' => 'Informe o nome.',
                'email' => 'Informe o e-mail.',
                'password' => 'Informe a senha.',
            ]);
    }

    public function test_the_user_list_hides_the_developer_actions_from_other_admins(): void
    {
        $other = User::factory()->create();

        $this->actingAs($other)
            ->get(route('admin.usuarios.index'))
            ->assertOk()
            ->assertSee('Somente o próprio usuário pode alterar esta conta.', false)
            ->assertSee(route('admin.usuarios.edit', $other), false)
            ->assertDontSee(route('admin.usuarios.edit', $this->developer), false)
            ->assertDontSee(route('admin.usuarios.destroy', $this->developer), false);
    }

    public function test_another_admin_cannot_change_or_remove_the_developer(): void
    {
        $other = User::factory()->create();

        $this->actingAs($other)
            ->from(route('admin.usuarios.index'))
            ->put(route('admin.usuarios.update', $this->developer), [
                'name' => 'Invadido',
                'email' => 'invadido@example.com',
            ])
            ->assertRedirect(route('admin.usuarios.index'))
            ->assertSessionHas('error', 'Você não tem permissão para esta ação.');

        $this->actingAs($other)
            ->from(route('admin.usuarios.index'))
            ->delete(route('admin.usuarios.destroy', $this->developer))
            ->assertRedirect(route('admin.usuarios.index'))
            ->assertSessionHas('error', 'Você não tem permissão para esta ação.');

        $this->assertSame('developer', $this->developer->fresh()->name);
        $this->assertModelExists($this->developer);
    }

    public function test_an_admin_cannot_remove_their_own_account(): void
    {
        $other = User::factory()->create();

        $this->actingAs($other)
            ->from(route('admin.usuarios.index'))
            ->delete(route('admin.usuarios.destroy', $other))
            ->assertRedirect(route('admin.usuarios.index'))
            ->assertSessionHas('error', 'Você não tem permissão para esta ação.');

        $this->assertModelExists($other);
    }

    public function test_an_admin_can_edit_another_user_and_keep_the_password(): void
    {
        $other = User::factory()->create();
        $third = User::factory()->create([
            'name' => 'Carlos',
            'email' => 'carlos@arvifor.com.br',
        ]);
        $previousPassword = $third->password;

        $this->actingAs($other)
            ->put(route('admin.usuarios.update', $third), [
                'name' => 'Carlos Lima',
                'email' => 'carlos@arvifor.com.br',
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertRedirect(route('admin.usuarios.index'))
            ->assertSessionHas('success', 'Usuário atualizado.');

        $third->refresh();

        $this->assertSame('Carlos Lima', $third->name);
        $this->assertSame($previousPassword, $third->password);
    }

    public function test_an_admin_can_remove_another_user(): void
    {
        $other = User::factory()->create();
        $third = User::factory()->create();

        $this->actingAs($other)
            ->delete(route('admin.usuarios.destroy', $third))
            ->assertRedirect(route('admin.usuarios.index'))
            ->assertSessionHas('success', 'Usuário removido.');

        $this->assertModelMissing($third);
        $this->assertModelExists($other);
    }

    public function test_the_developer_can_update_and_remove_the_protected_account(): void
    {
        $this->actingAs($this->developer)
            ->put(route('admin.usuarios.update', $this->developer), [
                'name' => 'developer',
                'email' => 'contato@innsystem.com.br',
                'password' => '654321',
                'password_confirmation' => '654321',
            ])
            ->assertRedirect(route('admin.usuarios.index'));

        $this->assertTrue(Hash::check('654321', $this->developer->fresh()->password));

        $this->actingAs($this->developer->fresh())
            ->delete(route('admin.usuarios.destroy', $this->developer))
            ->assertRedirect(route('admin.login'))
            ->assertSessionHas('success', 'Sua conta foi removida.');

        $this->assertGuest();
        $this->assertModelMissing($this->developer);
    }
}
