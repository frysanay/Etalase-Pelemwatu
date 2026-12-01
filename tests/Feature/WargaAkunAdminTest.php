<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class WargaAkunAdminTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
    }

    private function makeWarga(array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Warga Test',
            'phone' => '081234567890',
            'password' => Hash::make('password123'),
            'role' => 'warga',
        ], $overrides));
    }

    public function test_endpoints_menolak_tanpa_token_dan_untuk_warga(): void
    {
        $this->getJson('/api/admin/warga')->assertUnauthorized();
        $this->postJson('/api/admin/warga/1/reset-password')->assertUnauthorized();

        Sanctum::actingAs($this->makeWarga());

        $this->getJson('/api/admin/warga')->assertForbidden();
        $this->postJson('/api/admin/warga/1/reset-password')->assertForbidden();
    }

    public function test_index_hanya_memuat_warga_mencari_dan_memiliki_meta_paginasi(): void
    {
        $admin = $this->makeAdmin();
        $this->makeWarga([
            'name' => 'Nama Pencarian',
            'phone' => '081111111111',
            'email' => 'nama@test.id',
        ]);
        $this->makeWarga([
            'name' => 'Warga Nomor',
            'phone' => '082222222222',
        ]);
        for ($i = 0; $i < 14; $i++) {
            $this->makeWarga([
                'name' => 'Warga '.$i,
                'phone' => '083'.str_pad((string) $i, 9, '0', STR_PAD_LEFT),
            ]);
        }

        Sanctum::actingAs($admin);

        $response = $this->getJson('/api/admin/warga');
        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'data' => ['*' => ['id', 'name', 'phone', 'email', 'created_at', 'must_change_password']],
                'meta' => ['current_page', 'last_page', 'total'],
            ]);

        $this->assertCount(15, $response->json('data'));
        $this->assertSame(16, $response->json('meta.total'));
        $this->assertSame(2, $response->json('meta.last_page'));
        $this->assertNotContains('Admin Test', collect($response->json('data'))->pluck('name')->all());
        $this->assertArrayNotHasKey('password', $response->json('data.0'));
        $this->assertArrayNotHasKey('remember_token', $response->json('data.0'));

        $response->assertJsonPath('data.0.created_at', now()->format('Y-m-d'));
        $this->getJson('/api/admin/warga?q=Nama%20Pencarian')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Nama Pencarian');
        $this->getJson('/api/admin/warga?q=082222222222')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Warga Nomor');
    }

    public function test_reset_password_membuat_sandi_aman_mencabut_token_dan_tidak_mengungkapnya_di_header(): void
    {
        $admin = $this->makeAdmin();
        $warga = $this->makeWarga();
        $warga->createToken('token-satu');
        $warga->createToken('token-dua');
        Sanctum::actingAs($admin);

        $response = $this->postJson('/api/admin/warga/'.$warga->id.'/reset-password');

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.id', $warga->id)
            ->assertJsonPath('data.name', $warga->name)
            ->assertJsonPath('data.phone', $warga->phone);

        $temporaryPassword = $response->json('data.temporary_password');
        $alphabet = '23456789ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz';
        $this->assertSame(10, strlen($temporaryPassword));
        $this->assertMatchesRegularExpression('/^['.preg_quote($alphabet, '/').']{10}$/', $temporaryPassword);
        $this->assertTrue(Hash::check($temporaryPassword, $warga->fresh()->password));
        $this->assertFalse(Hash::check('password123', $warga->fresh()->password));
        $this->assertTrue($warga->fresh()->must_change_password);
        $this->assertSame(0, $warga->tokens()->count());
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
    }

    public function test_reset_password_mengembalikan_404_untuk_id_tidak_ada_atau_admin(): void
    {
        $admin = $this->makeAdmin();
        Sanctum::actingAs($admin);

        $this->postJson('/api/admin/warga/99999/reset-password')
            ->assertNotFound()
            ->assertExactJson(['status' => 'error', 'message' => 'Akun warga tidak ditemukan.']);
        $this->postJson('/api/admin/warga/'.$admin->id.'/reset-password')
            ->assertNotFound()
            ->assertExactJson(['status' => 'error', 'message' => 'Akun warga tidak ditemukan.']);
    }

    public function test_warga_login_dengan_sandi_reset_lalu_wajib_mengganti_sandi(): void
    {
        $admin = $this->makeAdmin();
        $warga = $this->makeWarga();
        Sanctum::actingAs($admin);
        $reset = $this->postJson('/api/admin/warga/'.$warga->id.'/reset-password');
        $temporaryPassword = $reset->json('data.temporary_password');

        $login = $this->postJson('/api/warga/login', [
            'login' => $warga->phone,
            'password' => $temporaryPassword,
        ]);
        $login->assertOk()
            ->assertJsonPath('data.user.must_change_password', true);

        $this->app['auth']->forgetGuards();
        $token = $login->json('data.token');
        $this->withToken($token)->getJson('/api/warga/verify')
            ->assertOk()
            ->assertJsonPath('data.user.must_change_password', true);
        $this->withToken($token)->getJson('/api/warga/profile')
            ->assertOk()
            ->assertJsonPath('data.must_change_password', true);
        $this->withToken($token)
            ->putJson('/api/warga/password', [
                'current_password' => $temporaryPassword,
                'password' => 'password-baru-123',
                'password_confirmation' => 'password-baru-123',
            ])->assertOk();

        $this->postJson('/api/warga/login', [
            'login' => $warga->phone,
            'password' => 'password-baru-123',
        ])->assertOk()
            ->assertJsonPath('data.user.must_change_password', false);
    }
}
