<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_account_can_be_edited_by_admin(): void
    {
        $admin = $this->createUser('admin', 'admin@lumina.com', 'admin');
        $other = $this->createUser('kasir', 'kasir@lumina.com', 'cashier');

        $response = $this->actingAs($admin)->put(route('users.update', $other), [
            'name' => 'Kasir Utama',
            'username' => 'kasir_utama',
            'email' => 'kasir.utama@lumina.com',
            'role' => 'admin',
            'password' => '',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Pengguna berhasil diperbarui.');

        $this->assertDatabaseHas('users', [
            'id' => $other->id,
            'name' => 'Kasir Utama',
            'username' => 'kasir_utama',
            'email' => 'kasir.utama@lumina.com',
            'role' => 'admin',
        ]);

        $this->assertTrue(Hash::check('password', $other->fresh()->password));
    }

    public function test_admin_can_edit_own_account_without_unique_validation_error(): void
    {
        $admin = $this->createUser('admin', 'admin@lumina.com', 'admin');

        $response = $this->actingAs($admin)->put(route('users.update', $admin), [
            'name' => 'Administrator Utama',
            'username' => 'admin',
            'email' => 'admin@lumina.com',
            'role' => 'admin',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $admin->refresh();

        $this->assertSame('Administrator Utama', $admin->name);
        $this->assertSame('admin', $admin->username);
        $this->assertSame('admin@lumina.com', $admin->email);
        $this->assertTrue(Hash::check('rahasia123', $admin->password));
    }

    public function test_editing_user_with_duplicate_username_is_rejected(): void
    {
        $admin = $this->createUser('admin', 'admin@lumina.com', 'admin');
        $other = $this->createUser('kasir', 'kasir@lumina.com', 'cashier');

        $this->actingAs($admin)->put(route('users.update', $other), [
            'name' => 'Kasir',
            'username' => 'admin',
            'email' => 'kasir@lumina.com',
            'role' => 'cashier',
            'password' => '',
        ])->assertSessionHasErrors('username');
    }

    public function test_edit_modals_are_rendered_outside_the_table_body(): void
    {
        $admin = $this->createUser('admin', 'admin@lumina.com', 'admin');
        $other = $this->createUser('kasir', 'kasir@lumina.com', 'cashier');

        $html = $this->actingAs($admin)->get(route('users.index'))->getContent();

        $this->assertStringContainsString('id="editUser'.$other->id.'"', $html);
        $this->assertLessThan(
            strpos($html, 'id="editUser'.$other->id.'"'),
            strpos($html, '</tbody>'),
            'Modal edit harus berada di luar tbody agar tombol Edit dapat dibuka.'
        );
    }

    public function test_user_cannot_delete_own_account(): void
    {
        $admin = $this->createUser('admin', 'admin@lumina.com', 'admin');

        $this->actingAs($admin)->delete(route('users.destroy', $admin))
            ->assertSessionHasErrors('user');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    private function createUser(string $username, string $email, string $role): User
    {
        return User::factory()->create([
            'name' => ucfirst($username),
            'username' => $username,
            'email' => $email,
            'role' => $role,
            'password' => 'password',
        ]);
    }
}
