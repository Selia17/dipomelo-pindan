<?php

namespace Tests\Feature;

use App\Models\Reservasi;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservasiTest extends TestCase
{
    use RefreshDatabase;

    private function buatPengunjung(): User
    {
        return User::create([
            'name' => 'Budi',
            'email' => 'budi@test.com',
            'no_hp' => '08123',
            'password' => bcrypt('password'),
            'role' => 'pengunjung',
        ]);
    }

    private function buatAdmin(): User
    {
        return User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'no_hp' => '08123',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
    }

    private function buatUnit(array $override = []): Unit
    {
        return Unit::create(array_merge([
            'kode_unit' => 'U-001',
            'nama_unit' => 'Unit Test',
            'jenis' => 'alang',
            'kapasitas' => 4,
            'tarif_per_hari' => 100000,
            'status' => 'aktif',
        ], $override));
    }

    public function test_login_valid(): void
    {
        $user = $this->buatPengunjung();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/unit');
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_invalid(): void
    {
        $this->buatPengunjung();

        $response = $this->post('/login', [
            'email' => 'budi@test.com',
            'password' => 'salah',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_pengunjung_akses_admin_dashboard_ditolak(): void
    {
        $user = $this->buatPengunjung();

        $response = $this->actingAs($user)->get('/admin/dashboard');

        $response->assertStatus(403);
    }

    public function test_tambah_unit_lengkap_berhasil(): void
    {
        $admin = $this->buatAdmin();

        $response = $this->actingAs($admin)->post('/admin/unit', [
            'kode_unit' => 'U-002',
            'nama_unit' => 'Unit Baru',
            'jenis' => 'alang',
            'kapasitas' => 5,
            'tarif_per_hari' => 120000,
            'status' => 'aktif',
        ]);

        $response->assertRedirect('/admin/unit');
        $this->assertDatabaseHas('unit', ['kode_unit' => 'U-002']);
    }

    public function test_tambah_unit_tanpa_kapasitas_gagal(): void
    {
        $admin = $this->buatAdmin();

        $response = $this->actingAs($admin)->post('/admin/unit', [
            'kode_unit' => 'U-003',
            'nama_unit' => 'Unit Tanpa Kap',
            'jenis' => 'alang',
            'tarif_per_hari' => 120000,
            'status' => 'aktif',
        ]);

        $response->assertSessionHasErrors('kapasitas');
        $this->assertDatabaseMissing('unit', ['kode_unit' => 'U-003']);
    }

    public function test_reservasi_unit_tersedia_berhasil_menunggu(): void
    {
        $user = $this->buatPengunjung();
        $unit = $this->buatUnit();

        $masuk = now()->addDays(5)->format('Y-m-d');
        $keluar = now()->addDays(7)->format('Y-m-d');

        $response = $this->actingAs($user)->post('/reservasi', [
            'units' => [$unit->id],
            'tanggal_masuk' => $masuk,
            'tanggal_keluar' => $keluar,
            'jumlah_orang' => 2,
            'keperluan' => 'menginap',
        ]);

        $response->assertRedirect('/reservasi');
        $this->assertDatabaseHas('reservasi', [
            'user_id' => $user->id,
            'status' => 'menunggu',
        ]);
    }

    public function test_reservasi_tanggal_bentrok_ditolak(): void
    {
        $user = $this->buatPengunjung();
        $unit = $this->buatUnit();

        $masuk = now()->addDays(5)->format('Y-m-d');
        $keluar = now()->addDays(7)->format('Y-m-d');

        // reservasi pertama dikonfirmasi
        $r = Reservasi::create([
            'kode_reservasi' => 'RSV-0001',
            'user_id' => $user->id,
            'tanggal_masuk' => $masuk,
            'tanggal_keluar' => $keluar,
            'jumlah_orang' => 2,
            'keperluan' => 'menginap',
            'total_biaya' => 300000,
            'status' => 'dikonfirmasi',
        ]);
        \App\Models\DetailReservasi::create([
            'reservasi_id' => $r->id,
            'unit_id' => $unit->id,
            'tarif' => 100000,
            'subtotal' => 300000,
        ]);

        $response = $this->actingAs($user)->post('/reservasi', [
            'units' => [$unit->id],
            'tanggal_masuk' => $masuk,
            'tanggal_keluar' => $keluar,
            'jumlah_orang' => 1,
            'keperluan' => 'menginap',
        ]);

        $response->assertSessionHasErrors('units');
    }

    public function test_admin_menyetujui_reservasi(): void
    {
        $admin = $this->buatAdmin();
        $user = $this->buatPengunjung();

        $r = Reservasi::create([
            'kode_reservasi' => 'RSV-0002',
            'user_id' => $user->id,
            'tanggal_masuk' => now()->addDays(10)->format('Y-m-d'),
            'tanggal_keluar' => now()->addDays(11)->format('Y-m-d'),
            'jumlah_orang' => 2,
            'keperluan' => 'menginap',
            'total_biaya' => 200000,
            'status' => 'menunggu',
        ]);

        $response = $this->actingAs($admin)->patch("/admin/reservasi/{$r->id}/status", [
            'status' => 'dikonfirmasi',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('reservasi', [
            'id' => $r->id,
            'status' => 'dikonfirmasi',
        ]);
    }

    public function test_laporan_menampilkan_total(): void
    {
        $admin = $this->buatAdmin();
        $user = $this->buatPengunjung();

        $r = Reservasi::create([
            'kode_reservasi' => 'RSV-0003',
            'user_id' => $user->id,
            'tanggal_masuk' => now()->subDays(5)->format('Y-m-d'),
            'tanggal_keluar' => now()->subDays(5)->format('Y-m-d'),
            'jumlah_orang' => 10,
            'keperluan' => 'ibadah',
            'total_biaya' => 500000,
            'status' => 'selesai',
        ]);

        $response = $this->actingAs($admin)->get('/admin/laporan');

        $response->assertStatus(200);
        $response->assertSee('500.000');
    }
}