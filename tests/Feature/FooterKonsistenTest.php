<?php

namespace Tests\Feature;

use App\Http\Controllers\API\ProfilDesaController;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class FooterKonsistenTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_kedua_halaman_memuat_heading_footer_dan_teks_pengelola(): void
    {
        foreach (['/', '/daftar-potensi'] as $url) {
            $res = $this->get($url)->assertOk();
            $res->assertSee('Navigasi');
            $res->assertSee('Layanan');
            $res->assertSee('Informasi');
            $res->assertSee('Alamat');
            $res->assertSee('Dikelola oleh Pengelola Desa Pelemwatu');
        }
    }

    /** @test */
    public function test_kedua_halaman_menampilkan_footer_deskripsi_default(): void
    {
        $default = ProfilDesaController::DEFAULTS['desa_footer_deskripsi'];

        foreach (['/', '/daftar-potensi'] as $url) {
            $this->get($url)->assertOk()->assertSee($default);
        }
    }

    /** @test */
    public function test_footer_deskripsi_diubah_tampil_di_kedua_halaman(): void
    {
        Setting::set('desa_footer_deskripsi', 'Teks Footer Baru Untuk Uji');
        Cache::forget('profil_desa_settings_v2');

        foreach (['/', '/daftar-potensi'] as $url) {
            $this->get($url)->assertOk()->assertSee('Teks Footer Baru Untuk Uji');
        }
    }

    /** @test */
    public function test_daftar_potensi_memuat_href_katalog_dan_tidak_ada_teks_lama(): void
    {
        $res = $this->get('/daftar-potensi')->assertOk();
        $res->assertSee('href="/#katalog"', false);
        $res->assertDontSee('Platform Digital Potensi Lokal Desa Pelemwatu, Kec. Menganti');
    }

    /** @test */
    public function test_hak_cipta_muncul_tepat_satu_kali_di_setiap_halaman(): void
    {
        foreach (['/', '/daftar-potensi'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertSame(1, substr_count($html, '&copy; 2026 EtalasePelemwatu'), "Hak cipta lebih dari sekali di $url");
        }
    }
}
