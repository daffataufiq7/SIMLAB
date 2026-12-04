<?php

namespace Tests\Feature;

use App\Models\Dokumen;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get(route('login'))->assertStatus(200);
    }

    public function test_core_module_routes_render_cleanly_across_roles(): void
    {
        $mhs = User::where('email', 'mahasiswa@simlab.test')->firstOrFail();
        $ptg = User::where('email', 'petugas@simlab.test')->firstOrFail();
        $kpl = User::where('email', 'kepala@simlab.test')->firstOrFail();
        $adm = User::where('email', 'admin@simlab.test')->firstOrFail();

        $this->actingAs($mhs)->get('/dashboard')->assertStatus(200);
        $this->actingAs($mhs)->get('/katalog-perangkat')->assertStatus(200);

        $this->actingAs($ptg)->get('/dashboard')->assertStatus(200);
        $this->actingAs($ptg)->get('/inventaris')->assertStatus(200);
        $this->actingAs($ptg)->get('/peminjaman/verifikasi')->assertStatus(200);
        $this->actingAs($ptg)->get('/pemeliharaan')->assertStatus(200);
        $this->actingAs($ptg)->get('/oas/dokumen')->assertStatus(200);
        $this->actingAs($ptg)->get('/kms')->assertStatus(200);

        $dok = Dokumen::first();
        if ($dok) {
            $this->actingAs($ptg)->get('/oas/dokumen/' . $dok->id_dokumen . '/unduh')->assertStatus(200);
        }

        $pj = Peminjaman::where('status_peminjaman', '!=', 'ditolak')->first();
        if ($pj) {
            $this->actingAs($ptg)->get('/peminjaman/' . $pj->id_peminjaman . '/edit')->assertStatus(200);
        }

        $this->actingAs($kpl)->get('/mis/dashboard')->assertStatus(200);
        $this->actingAs($kpl)->get('/mis/laporan')->assertStatus(200);
        $this->actingAs($kpl)->get('/mis/laporan/export-pdf')->assertStatus(200);
        $this->actingAs($kpl)->get('/mis/laporan/export-csv')->assertStatus(200);

        $this->actingAs($adm)->get('/dashboard')->assertStatus(200);
        $this->actingAs($adm)->get('/admin/pengguna')->assertStatus(200);
    }
}
