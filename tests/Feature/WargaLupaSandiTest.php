<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class WargaLupaSandiTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Admin Test',
            'email' => 'admin@test.id',
            'phone' => '081111111111',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ], $overrides));
    }

    private function makeWarga(array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Warga Test',
            'phone' => '082222222222',
            'email' => null,
            'password' => Hash::make('password123'),
            'role' => 'warga',
        ], $overrides));
    }

    private function expectedResponse(): array
    {
        return [
            'status' => 'success',
            'message' => 'Jika nomor atau email terdaftar, permintaan reset sandi Anda telah diteruskan ke admin desa. Admin akan mengirim sandi sementara melalui WhatsApp ke nomor yang terdaftar.',
        ];
    }

    public function test_permintaan_reset_warga_dengan_nomor_disimpan_dan_respons_tidak_mengungkap_akun(): void
    {
        $warga = $this->makeWarga();

        $registered = $this->postJson('/api/warga/forgot-password', [
            'login' => $warga->phone,
        ]);
        $registered->assertOk()->assertExactJson($this->expectedResponse());
        $requestedAt = $warga->fresh()->password_reset_requested_at->toDateTimeString();

        $unknown = $this->postJson('/api/warga/forgot-password', [
            'login' => '089999999999',
        ]);
        $unknown->assertOk()->assertExactJson($this->expectedResponse());
        $this->assertSame($registered->getContent(), $unknown->getContent());
        $this->assertSame($requestedAt, $warga->fresh()->password_reset_requested_at->toDateTimeString());
        $this->assertDatabaseCount('users', 1);
    }

    public function test_email_warga_dan_kredensial_admin_tidak_mengungkap_keberadaan_akun(): void
    {
        $warga = $this->makeWarga(['email' => 'warga@test.id']);
        $admin = $this->makeAdmin();

        $emailRequest = $this->postJson('/api/warga/forgot-password', [
            'login' => $warga->email,
        ]);
        $emailRequest->assertOk()->assertExactJson($this->expectedResponse());
        $this->assertNotNull($warga->fresh()->password_reset_requested_at);

        $adminEmailRequest = $this->postJson('/api/warga/forgot-password', [
            'login' => $admin->email,
        ]);
        $adminPhoneRequest = $this->postJson('/api/warga/forgot-password', [
            'login' => $admin->phone,
        ]);
        $adminEmailRequest->assertOk()->assertExactJson($this->expectedResponse());
        $adminPhoneRequest->assertOk()->assertExactJson($this->expectedResponse());
        $this->assertNull($admin->fresh()->password_reset_requested_at);
    }

    public function test_permintaan_kedua_tidak_mengubah_waktu_permintaan_awal(): void
    {
        $warga = $this->makeWarga();

        try {
            Carbon::setTestNow(Carbon::parse('2026-11-29 10:00:00'));
            $this->postJson('/api/warga/forgot-password', ['login' => $warga->phone])->assertOk();
            $requestedAt = $warga->fresh()->password_reset_requested_at->toDateTimeString();

            Carbon::setTestNow(Carbon::parse('2026-11-29 11:00:00'));
            $this->postJson('/api/warga/forgot-password', ['login' => $warga->phone])->assertOk();

            $this->assertSame($requestedAt, $warga->fresh()->password_reset_requested_at->toDateTimeString());
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_validasi_login_kosong_dan_batas_per_jam(): void
    {
        $this->postJson('/api/warga/forgot-password', ['login' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['login']);

        $login = 'limit-'.uniqid().'@example.test';
        for ($i = 0; $i < 3; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.77'])
                ->postJson('/api/warga/forgot-password', ['login' => $login])
                ->assertOk()
                ->assertExactJson($this->expectedResponse());
        }

        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.77'])
            ->postJson('/api/warga/forgot-password', ['login' => $login])
            ->assertStatus(429)
            ->assertExactJson([
                'status' => 'error',
                'message' => 'Terlalu banyak permintaan. Coba lagi nanti.',
            ]);
    }

    public function test_index_memprioritaskan_permintaan_dan_menghitung_semua_permintaan(): void
    {
        $admin = $this->makeAdmin();
        $oldRequest = $this->makeWarga([
            'name' => 'Permintaan Lama',
            'phone' => '082222222221',
        ]);
        $newRequest = $this->makeWarga([
            'name' => 'Permintaan Baru',
            'phone' => '082222222223',
        ]);
        $regular = $this->makeWarga([
            'name' => 'Akun Biasa',
            'phone' => '082222222224',
        ]);
        $oldRequest->forceFill(['password_reset_requested_at' => '2026-11-29 08:00:00'])->save();
        $newRequest->forceFill(['password_reset_requested_at' => '2026-11-29 09:00:00'])->save();
        Sanctum::actingAs($admin);

        $all = $this->getJson('/api/admin/warga');
        $all->assertOk()
            ->assertJsonPath('meta.reset_requests', 2)
            ->assertJsonPath('data.0.id', $oldRequest->id)
            ->assertJsonPath('data.1.id', $newRequest->id)
            ->assertJsonPath('data.0.reset_requested', true)
            ->assertJsonPath('data.0.password_reset_requested_at', '2026-11-29 08:00');

        $requests = $this->getJson('/api/admin/warga?status=permintaan');
        $requests->assertOk()
            ->assertJsonPath('meta.reset_requests', 2);
        $this->assertSame(
            [$oldRequest->id, $newRequest->id],
            collect($requests->json('data'))->pluck('id')->all()
        );
        $this->assertNotContains($regular->id, collect($requests->json('data'))->pluck('id')->all());
    }

    public function test_reset_password_membersihkan_permintaan(): void
    {
        $admin = $this->makeAdmin();
        $warga = $this->makeWarga(['password_reset_requested_at' => now()]);
        Sanctum::actingAs($admin);

        $this->postJson('/api/admin/warga/'.$warga->id.'/reset-password')
            ->assertOk();

        $this->assertNull($warga->fresh()->password_reset_requested_at);
    }

    public function test_dismiss_membersihkan_permintaan_tanpa_mengubah_password_atau_token(): void
    {
        $admin = $this->makeAdmin();
        $warga = $this->makeWarga(['password_reset_requested_at' => now()]);
        $token = $warga->createToken('tetap-aktif')->accessToken;
        $passwordHash = $warga->password;
        Sanctum::actingAs($admin);

        $this->postJson('/api/admin/warga/'.$warga->id.'/dismiss-reset')
            ->assertOk()
            ->assertExactJson(['status' => 'success', 'message' => 'Permintaan reset diabaikan.']);

        $this->assertNull($warga->fresh()->password_reset_requested_at);
        $this->assertSame($passwordHash, $warga->fresh()->password);
        $this->assertDatabaseHas('personal_access_tokens', ['id' => $token->id]);
    }

    public function test_dismiss_memerlukan_admin_dan_hanya_menerima_id_warga(): void
    {
        $this->postJson('/api/admin/warga/1/dismiss-reset')->assertUnauthorized();

        Sanctum::actingAs($this->makeWarga());
        $this->postJson('/api/admin/warga/1/dismiss-reset')->assertForbidden();

        $admin = $this->makeAdmin();
        Sanctum::actingAs($admin);
        $this->postJson('/api/admin/warga/99999/dismiss-reset')
            ->assertNotFound()
            ->assertExactJson(['status' => 'error', 'message' => 'Akun warga tidak ditemukan.']);
        $this->postJson('/api/admin/warga/'.$admin->id.'/dismiss-reset')
            ->assertNotFound()
            ->assertExactJson(['status' => 'error', 'message' => 'Akun warga tidak ditemukan.']);
    }
}
