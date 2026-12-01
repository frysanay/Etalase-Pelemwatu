<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class WargaStatusSandiTest extends TestCase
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
            'phone' => '082222222222',
            'password' => Hash::make('password123'),
            'role' => 'warga',
        ], $overrides));
    }

    public function test_index_mengirim_waktu_permintaan_iso_dan_format_lama(): void
    {
        $requestedAt = Carbon::parse('2026-11-29 12:34:56', 'UTC');

        try {
            Carbon::setTestNow($requestedAt);
            $admin = $this->makeAdmin();
            $warga = $this->makeWarga(['password_reset_requested_at' => $requestedAt]);
            $wargaTanpaPermintaan = $this->makeWarga([
                'phone' => '082222222223',
                'password_reset_requested_at' => null,
            ]);
            Sanctum::actingAs($admin);

            $response = $this->getJson('/api/admin/warga')->assertOk();
            $items = collect($response->json('data'))->keyBy('id');
            $item = $items->get($warga->id);
            $withoutRequest = $items->get($wargaTanpaPermintaan->id);
            $iso = $item['password_reset_requested_iso'];

            $this->assertStringContainsString('T', $iso);
            $this->assertMatchesRegularExpression('/(?:\+00:00|Z)$/', $iso);
            $this->assertTrue(Carbon::parse($iso)->equalTo($requestedAt));
            $this->assertSame($requestedAt->format('Y-m-d H:i'), $item['password_reset_requested_at']);
            $this->assertNull($withoutRequest['password_reset_requested_iso']);
            $this->assertNull($withoutRequest['password_reset_requested_at']);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_reset_lalu_ganti_sandi_memperbarui_status_sandi(): void
    {
        $admin = $this->makeAdmin();
        $warga = $this->makeWarga(['password_reset_requested_at' => now()]);
        Sanctum::actingAs($admin);

        $reset = $this->postJson('/api/admin/warga/'.$warga->id.'/reset-password')->assertOk();
        $temporaryPassword = $reset->json('data.temporary_password');
        $adminList = $this->getJson('/api/admin/warga')->assertOk();
        $adminList->assertJsonPath('data.0.must_change_password', true)
            ->assertJsonPath('data.0.reset_requested', false);

        $login = $this->postJson('/api/warga/login', [
            'login' => $warga->phone,
            'password' => $temporaryPassword,
        ])->assertOk()
            ->assertJsonPath('data.user.must_change_password', true);

        $this->app['auth']->forgetGuards();
        $this->withToken($login->json('data.token'))
            ->putJson('/api/warga/password', [
                'current_password' => $temporaryPassword,
                'password' => 'password-baru-123',
                'password_confirmation' => 'password-baru-123',
            ])->assertOk();

        $this->app['auth']->forgetGuards();
        Sanctum::actingAs($admin);
        $this->getJson('/api/admin/warga')->assertOk()
            ->assertJsonPath('data.0.must_change_password', false);
    }

    public function test_ganti_sandi_sendiri_membersihkan_permintaan_reset(): void
    {
        $admin = $this->makeAdmin();
        $warga = $this->makeWarga(['password_reset_requested_at' => now()]);
        $token = $warga->createToken('warga-test')->plainTextToken;

        $this->withToken($token)->putJson('/api/warga/password', [
            'current_password' => 'password123',
            'password' => 'password-baru-123',
            'password_confirmation' => 'password-baru-123',
        ])->assertOk();

        $this->assertNull($warga->fresh()->password_reset_requested_at);
        $this->assertFalse($warga->fresh()->must_change_password);

        $this->app['auth']->forgetGuards();
        Sanctum::actingAs($admin);
        $this->getJson('/api/admin/warga')->assertOk()
            ->assertJsonPath('data.0.reset_requested', false)
            ->assertJsonPath('data.0.password_reset_requested_iso', null);
    }
}
