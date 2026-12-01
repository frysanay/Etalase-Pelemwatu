<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminDashboardNoDummyTest extends TestCase
{
    public function test_dashboard_tidak_memuat_potensi_contoh_statis(): void
    {
        $response = $this->get('/admin');

        $response->assertOk()
            ->assertSee('id="dashboardRecentTbody"', false)
            ->assertDontSee('Omah Dimsum')
            ->assertDontSee('Moni Laundry')
            ->assertDontSee('My Kost')
            ->assertDontSee('Ibu Siti')
            ->assertDontSee('Bpk. Budi');
    }
}
