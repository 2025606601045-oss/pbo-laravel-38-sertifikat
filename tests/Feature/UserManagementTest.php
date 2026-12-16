<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    // Membuat Admin untuk pengujian
    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => 'Password123',
            'role' => 'admin',
        ]);
    }

    // Admin dapat membuka halaman daftar pengguna
    public function test_admin_dapat_membuka_daftar_pengguna(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->get(route('users.index'));

        $response->assertStatus(200);
    }

    // Admin dapat menambahkan pengguna
    public function test_admin_dapat_menambahkan_pengguna(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->post(route('users.store'), [
                'name' => 'Peserta Test',
                'email' => 'peserta@test.com',
                'password' => 'Password123',
                'password_confirmation' => 'Password123',
                'role' => 'peserta',
            ]);

        $response->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'peserta@test.com',
            'role' => 'peserta',
        ]);
    }

    // Admin dapat mengedit pengguna
    public function test_admin_dapat_mengedit_pengguna(): void
    {
        $admin = $this->createAdmin();

        $user = User::create([
            'name' => 'Peserta Lama',
            'email' => 'lama@test.com',
            'password' => 'Password123',
            'role' => 'peserta',
        ]);

        $response = $this->actingAs($admin)
            ->put(route('users.update', $user), [
                'name' => 'Peserta Baru',
                'email' => 'lama@test.com',
                'password' => '',
                'role' => 'peserta',
            ]);

        $response->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Peserta Baru',
        ]);
    }

    // Admin dapat menghapus pengguna lain
    public function test_admin_dapat_menghapus_pengguna(): void
    {
        $admin = $this->createAdmin();

        $user = User::create([
            'name' => 'Peserta Hapus',
            'email' => 'hapus@test.com',
            'password' => 'Password123',
            'role' => 'peserta',
        ]);

        $response = $this->actingAs($admin)
            ->delete(route('users.destroy', $user));

        $response->assertRedirect(route('users.index'));

        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
        ]);
    }

    // Pengguna tidak dapat menghapus akun sendiri
    public function test_admin_tidak_dapat_menghapus_akun_sendiri(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->delete(route('users.destroy', $admin));

        $response->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
        ]);
    }

    // Admin terakhir tidak dapat dihapus
    public function test_admin_terakhir_tidak_dapat_dihapus(): void
    {
        $adminPertama = $this->createAdmin();

        $adminKedua = User::create([
            'name' => 'Admin Kedua',
            'email' => 'admin2@test.com',
            'password' => 'Password123',
            'role' => 'admin',
        ]);

        // Admin kedua menghapus Admin pertama.
        $this->actingAs($adminKedua)
            ->delete(route('users.destroy', $adminPertama))
            ->assertRedirect(route('users.index'));

        // Admin pertama mencoba menghapus Admin kedua
        // yang sekarang menjadi Admin terakhir.
        $response = $this->actingAs($adminPertama)
            ->delete(route('users.destroy', $adminKedua));

        $response->assertRedirect();

        $response->assertSessionHas(
            'error',
            'Minimal harus ada satu akun Admin.'
        );

        $this->assertDatabaseHas('users', [
            'id' => $adminKedua->id,
            'role' => 'admin',
        ]);
    }
}
